# React Admin (Vite + Hot Reload for WordPress)

A WordPress plugin that integrates **React.js with Vite** to build a modern admin panel with **Hot Module Replacement (HMR)** enabled during development.

This setup allows instant UI updates inside the WordPress admin without rebuilding assets on every change.

---

## Features

- React-based WordPress admin page
- Vite dev server integration
- Hot reload (React Fast Refresh)
- Fast development workflow
- Clean PHP + React separation

---

## Requirements

- WordPress 6.5+
- PHP 8+
- Node.js 18+
- npm or yarn

---

## Installation

Clone the repository into your WordPress plugins directory:

```bash
git clone https://github.com/developerbayazid/react-admin.git


Navigate to the React app folder and install dependencies:

cd app
npm install

Vite Configuration

Edit vite.config.js and enable CORS:

server: {
    cors: true,
    port: 5174
}


This allows WordPress admin to load Vite assets during development.

Start Development Server

Run the Vite dev server:

npm run dev


Vite will be available at:

http://localhost:5174

WordPress Plugin Code

Main plugin file:

<?php
/**
 * Plugin Name: React Admin
 * Description: React based admin panel for WordPress
 * Author: Bayazid Hasan
 * Author URI: https://github.com/developerbayazid
 */


The plugin:

Registers an admin menu page

Loads React from Vite dev server

Injects React Fast Refresh runtime

Renders a React root container

React Fast Refresh (Hot Reload)

To enable hot reload inside WordPress admin, the following script is injected using the admin_head hook:

<script type="module">
    import RefreshRuntime from 'http://localhost:5174/@react-refresh'
    RefreshRuntime.injectIntoGlobalHook(window)
    window.$RefreshReg$ = () => {}
    window.$RefreshSig$ = () => (type) => type
</script>


This script must be loaded before React to enable React Fast Refresh.

Loading React Entry File

React is loaded using:

wp_enqueue_script_module(
    'react-admin-vite-js',
    'http://localhost:5174/src/main.jsx',
    [],
    time()
);


This connects WordPress admin directly to the Vite dev server.

React Root Element

The React app is mounted inside the WordPress admin page:

<div id="root"></div>

Development Workflow

Start WordPress

Run npm run dev

Open WordPress admin

Navigate to React Admin

Edit React files and see instant updates (HMR)

Production Build (Recommended)

For production usage:

npm run build


Then:

Load assets from /dist

Remove the React refresh preamble

Disable loading from localhost

This repository focuses on development workflow only.

Notes

Vite dev server must be running

Do not use dev server in production

Hot reload works only in development mode

Author

Bayazid Hasan
GitHub: https://github.com/developerbayazid
```
