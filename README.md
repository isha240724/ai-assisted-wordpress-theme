# AI Assisted Starter Theme

This is a basic WordPress theme for the assignment. It uses keywords entered in the admin panel to generate a homepage heading and paragraph with an AI API.

## Theme files

- `style.css` - Theme information and page styling.
- `functions.php` - Admin settings page and AI request.
- `index.php` - Displays the generated heading and paragraph.

## Installation

1. Copy the `ai-assisted-theme` folder into `wp-content/themes/`.
2. Open the WordPress dashboard.
3. Go to **Appearance > Themes** and activate **AI Assisted Starter Theme**.
4. Open **AI Theme Settings** from the dashboard menu.
5. Enter your AI API key and save the settings.
6. Enter keywords such as `organic skincare, natural products`.
7. Click **Generate with AI**.
8. Open the homepage to see the generated content.

## How AI integration works

The theme sends the entered keywords to the AI service using a WordPress HTTP request. The prompt asks the AI to return a short hero heading and paragraph in JSON format. The response is saved in WordPress options and displayed on the homepage.

The API key is entered in the dashboard and is not written directly into the theme code. The theme also checks the admin request nonce and sanitizes the saved and displayed values.

## Prompt design

The prompt is kept short and specific. It tells the AI what content is needed, gives the keywords, and asks for a fixed JSON format. This makes it easier for the theme to read the response and show the correct fields on the homepage.

## Notes

- An active internet connection and a valid API key are required.
- API usage may have a cost depending on the provider account.
- This is a starter assignment theme, not a full production theme.
