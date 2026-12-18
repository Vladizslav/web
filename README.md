# Web laboratory works

Учебный веб-проект с лабораторными работами (`lab1`–`lab8`).

## Деплой в Sprintbox

Workflow `.github/workflows/deploy.yml` подготовлен для загрузки файлов в `/opt/web` через SSH. Перед запуском нужно добавить в GitHub Actions Secrets:

- `SPRINTBOX_HOST` — IP или домен Sprintbox;
- `SPRINTBOX_USERNAME` — SSH-пользователь;
- `SPRINTBOX_SSH_KEY` — приватный SSH-ключ без пароля в репозитории.

Каталог Discord-бота `/opt/chill-bot` workflow не изменяет.
