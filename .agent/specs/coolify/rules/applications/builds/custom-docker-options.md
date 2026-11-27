# Applications › Builds › Custom Docker options

Source: coollabsio/coolify-docs `content/docs/applications/builds/custom-docker-options.mdx` @ main `4445fa9a`.

- **General > Custom Docker Options** adds container-runtime args only; image construction belongs in a Dockerfile; use dedicated settings for CPU/memory/GPU/ports/storage/env when they exist.
- Supported allow-list (anything else is not applied; the deployment log warns, listing each option Coolify did not apply): `--ip --ip6 --shm-size --dns --cap-add --cap-drop --security-opt --sysctl --device --ulimit --init --privileged --gpus --hostname --entrypoint --add-host --pids-limit --read-only --runtime --tmpfs -i/--interactive -t/--tty (-it combined)`.
- Example: `--shm-size 1g --init`.
- `--entrypoint` accepted forms: `--entrypoint /bin/sh`, `--entrypoint="/app/start-worker.sh"`, `--entrypoint "sh -c 'php artisan horizon'"` (quoted form for spaces/args); converted to the Compose `entrypoint` field.
- The executable must exist inside the image; if it exits, Docker treats the container as stopped.
- Use cases: run a worker from the same image (`--entrypoint "sh -c 'npm run worker'"`); run an image-owned init script (`--entrypoint /app/custom-init.sh`).
- Exactly one `--entrypoint` value; put extra arguments inside the quoted value.
- `--privileged`, `--device`, and added capabilities weaken isolation — grant only what the app requires.
- `-i` keeps stdin open (`stdin_open`), `-t` allocates a TTY (`tty`) — the web terminal can then connect to the main process in **Console** mode (game servers, REPLs).
- `--security-opt seccomp=/etc/docker/seccomp-profile.json`: put the profile on the server, absolute path; a missing file fails the deployment with `bind source path does not exist`.
- `--gpus all` / `--gpus 2` / `--gpus "device=0,1"` convert to a Compose GPU device request with the `nvidia` driver. When **GPU access** is enabled under **Advanced > GPU**, Coolify ignores `--gpus` and uses the GPU settings (log message) — use one method, not both.
