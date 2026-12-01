"""Deploy the pushed GitHub code to tennesseegolfcourses.com through the cPanel API.

    python3 deploy.py

1. Checks local main is pushed to GitHub (origin/main).
2. Has cPanel pull the repo (Git Version Control > Update from Remote).
3. Has cPanel deploy it (Deploy HEAD Commit), which runs .cpanel.yml.
4. Waits for the deploy to finish and confirms the homepage loads.

Needs CPANEL_USER, CPANEL_TOKEN, CPANEL_HOST in .env (never committed).
"""
import json
import subprocess
import sys
import time
import urllib.parse
import urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parent
REPO_NAME = "tennessee-golf-courses"
SITE = "https://tennesseegolfcourses.com"


def env():
    vals = {}
    for line in (ROOT / ".env").read_text().splitlines():
        if "=" in line and not line.startswith("#"):
            k, _, v = line.partition("=")
            vals[k.strip()] = v.strip()
    return vals


def git(*args):
    return subprocess.run(["git", *args], cwd=ROOT, capture_output=True, text=True,
                          check=True).stdout.strip()


def cpanel(cfg, module_func, method="GET", **params):
    url = f"https://{cfg['CPANEL_HOST']}/execute/{module_func}"
    data = urllib.parse.urlencode(params)
    if method == "GET":
        req = urllib.request.Request(f"{url}?{data}")
    else:
        req = urllib.request.Request(url, data=data.encode())
    req.add_header("Authorization", f"cpanel {cfg['CPANEL_USER']}:{cfg['CPANEL_TOKEN']}")
    with urllib.request.urlopen(req, timeout=120) as resp:
        body = json.load(resp)
    if not body.get("status"):
        sys.exit(f"cPanel {module_func} failed: {body.get('errors')}")
    return body.get("data")


def find_repo(cfg):
    for r in cpanel(cfg, "VersionControl/retrieve"):
        if REPO_NAME in (r.get("source_repository") or {}).get("url", "") or \
                r["repository_root"].rstrip("/").endswith(REPO_NAME):
            return r
    sys.exit(f"No cPanel repo for {REPO_NAME}")


def main():
    cfg = env()
    git("fetch", "-q", "origin")
    local = git("rev-parse", "HEAD")
    if local != git("rev-parse", "origin/main"):
        sys.exit("Local HEAD isn't what's on GitHub. Commit and push first.")

    repo = find_repo(cfg)
    root = repo["repository_root"]
    server = (repo.get("last_update") or {}).get("identifier")
    if server != local:
        print(f"Server repo {server[:7] if server else '?'} -> {local[:7]}: pulling...")
        cpanel(cfg, "VersionControl/update", method="POST", repository_root=root, branch="main")
        server = (find_repo(cfg).get("last_update") or {}).get("identifier")
        if server != local:
            sys.exit(f"Pull didn't land: server repo is on {server}.")

    print("Deploying (runs .cpanel.yml)...")
    dep = cpanel(cfg, "VersionControlDeployment/create", method="POST", repository_root=root)
    dep_id = dep.get("deploy_id")
    for _ in range(60):
        time.sleep(3)
        done = [d for d in cpanel(cfg, "VersionControlDeployment/retrieve")
                if d.get("deploy_id") == dep_id]
        ts = (done[0].get("timestamps") or {}) if done else {}
        if ts.get("failed"):
            sys.exit(f"Deploy failed. Log on server: {done[0].get('log_path')}")
        if ts.get("succeeded"):
            break
    else:
        sys.exit("Deploy still running after 3 minutes; check cPanel.")

    with urllib.request.urlopen(SITE, timeout=60) as resp:
        print(f"{SITE} -> {resp.status}. Live on {local[:7]}.")


if __name__ == "__main__":
    main()
