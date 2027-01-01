# jiser.ai

Static website for Jiser.AI, built from the `jiser-ai` WordPress theme (jiser-ai-theme.zip).

- `docs/` – the published site (GitHub Pages serves this folder)
- `build/theme/` – the original theme files (text, images, styles, articles)
- `build/build.js` – turns the theme into the static pages

To change the site, edit the theme files or `build/build.js`, then rebuild:

    node build/build.js build/theme build/dashicons.min.css docs

The "Request to Join" form is the theme's placeholder and does not send anything yet.
