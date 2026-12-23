![Easy Twitter Feed Widget](.github/assets/banner-1544x500.png)

# Easy Twitter Feed Widget

Show the X (formerly Twitter) posts you choose, and a Follow on X card, with blocks and ready-made designs. No API key needed.

**[Download the plugin](https://wordpress.org/plugins/easy-twitter-feed-widget/)** from WordPress.org, or search for "Easy Twitter Feed Widget" under **Plugins → Add New Plugin**. Please do not use "Code → Download ZIP": its folder has the wrong name.

[Live demo](https://plugins.designorbital.com/easy-twitter-feed-widget-plugin/) | [Documentation](https://designorbital.com/wordpress-doc/how-to-show-x-posts-in-wordpress/) | [Plugin page](https://designorbital.com/wordpress-plugin/free-wordpress-twitter-feed-plugin/)

Easy Twitter Feed Widget adds two blocks for X, formerly Twitter:

* **X Posts** shows the posts you choose. Paste their links and they become cards in your theme's look.
* **Follow on X** is a small card with your name, picture and a follow button.

**Please note: this is not an automatic feed.** You choose the posts, and new posts do not appear by themselves. X's free timeline no longer loads reliably on other websites, and X charges for the access an automatic feed needs.

### What you get

* **Twelve ready-made designs**: cards, soft cards, lines, speech bubbles, one large post and a small sidebar list for posts, and six designs for the Follow card. Or start blank.
* **No API key and no X developer account.**
* **Fast**: posts are saved on your site. Cards load no script and nothing from X.
* **Columns or a list**, with WordPress's own layout, color, border and text settings.
* **X's official embed** as a second choice, when you want to show photos and videos on your page.
* **Works in the Site Editor**: use the blocks in pages, posts, templates, headers and footers.

### How to use it

1. Add the **X Posts** block and choose a design.
2. On X, open a post's Share menu and choose Copy link. Paste one or more links into the block.
3. Select a post to add its author's picture. X's free service does not send it.

### Do you use the old widget?

Your widget and its settings are kept. Because X's timeline often stays empty for visitors, the widget now shows a **Follow on X card** with your username. To go back to X's timeline, open **Settings → Easy Twitter Feed Widget → Settings**.

### More from DesignOrbital

[DesignOrbital Starter Blocks](https://wordpress.org/plugins/designorbital-starter-blocks/) adds more free blocks, such as a slider, counters and a countdown.

### Source code

The readable source of the built files is in the `src` folder. Build it with `npm install` and `npm run build`.

This plugin is made by DesignOrbital and is not connected to or endorsed by X Corp.

## External services

This plugin uses two services of X Corp. ([Terms of Service](https://x.com/tos), [Privacy Policy](https://x.com/privacy)):

* **X's embed service (publish.x.com)** gets the text, author and date of a post. Your server contacts it only when someone adds or refreshes a post in the editor, and sends the link of that post. Your visitors never contact it.
* **X's embed script (platform.twitter.com/widgets.js)** draws X's own embed and timeline. It loads only on pages where you choose "X's official embed" in the X Posts block, or "X's own timeline" for the old widget. Visitors' browsers then connect to X, which receives their IP address and browser details and can set cookies.

With the default settings, your visitors' browsers do not connect to X until they click a link.

## Installation

1. In your dashboard, go to **Plugins → Add New Plugin** and search for "Easy Twitter Feed Widget".
2. Install and activate the plugin.
3. Edit a page and add the **X Posts** or **Follow on X** block.

## Frequently Asked Questions

### Can it show my latest posts automatically?

No. X charges for that access, and its free timeline is not reliable. You choose the posts yourself.

### Why does my old widget show a card instead of tweets?

X's free timeline often shows visitors only a link or an empty space. The card always works. You can switch back in **Settings → Easy Twitter Feed Widget → Settings**; check the result in a private window.

### My widget disappeared after the update. Why?

It was made with a Widget ID and has no username of yours. Edit the widget and enter your X username.

### Why is there no author picture or photo?

X's free service sends only the text, the author's name and the date. Choose the author's picture once in the block. To show photos and videos, set **Show posts as** to X's official embed.

### What happens when a post is changed or deleted on X?

The card keeps the text it had. Select the post and use the refresh button in its toolbar, or remove it.

## Screenshots

**X Posts as cards, with a Follow on X card below.**

![X Posts as cards, with a Follow on X card below.](.github/assets/screenshot-1.png)

**Choose from six ready-made designs for your posts.**

![Choose from six ready-made designs for your posts.](.github/assets/screenshot-2.png)

**Paste the links of the posts, one per line.**

![Paste the links of the posts, one per line.](.github/assets/screenshot-3.png)

**The X Posts block and its settings in the editor.**

![The X Posts block and its settings in the editor.](.github/assets/screenshot-4.png)

## Changelog

### 1.0.0

* New: X Posts block, with six ready-made designs.
* New: Follow on X block, with six ready-made designs.
* New: Admin page under Settings → Easy Twitter Feed Widget.
* Changed: The old widget shows a Follow on X card, because X's timeline no longer loads reliably. You can switch back in the settings.
* Changed: X's script loads only on pages that need it.
* Security: The old widget escapes everything it prints.
* Requires WordPress 7.1 and PHP 7.4.

### 0.9 - December 20, 2017

* Update: Redirect to welcome screen upon plugin activation is dropped.
* Update: Fixed text domain.

## Upgrade Notice

### 1.0.0
X's free timeline no longer loads reliably, so the old widget now shows a Follow on X card. You can switch back in the settings. New blocks: X Posts and Follow on X.

## License

GPL-3.0-or-later
