# Catalina Local WordPress

Local URL: `https://catalina.test`

## Current Setup

- WordPress core is installed in this project root.
- Database: `cat_db`
- Custom theme: `wp-content/themes/catalina`
- Approved design: `project-files/design-approved/theme-04.png`
- Local nginx and hosts snippets are in `config/`.

## Theme Commands

Run from `wp-content/themes/catalina`:

```bash
npm run dev
npm run build
```

## Local Activation Notes

The project-local files are ready, but nginx and hosts installation require privileged system writes:

```bash
sudo install -m 644 config/nginx/catalina.test.conf /etc/nginx/sites-available/catalina.test
sudo ln -s /etc/nginx/sites-available/catalina.test /etc/nginx/sites-enabled/catalina.test
sudo sh -c 'cat config/hosts/catalina.test.hosts >> /etc/hosts'
sudo nginx -t
sudo systemctl reload nginx
```
