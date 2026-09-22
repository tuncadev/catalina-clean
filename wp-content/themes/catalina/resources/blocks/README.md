# Catalina Blocks

Future custom blocks should live in `resources/blocks/{slug}`.

Expected structure:

```text
block.json
render.php
template.php
editor.js
frontend.js
editor.css
frontend.css
```

Use `block.json` registration and importable ACF JSON field groups. Do not register ACF fields in PHP.
