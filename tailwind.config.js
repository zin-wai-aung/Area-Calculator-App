/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    // Project files
    "./*.html",
    "./*.php",
    "./src/**/*.{html,js,php}",

    // Template files
    "./template/**/*.{html,js,php}",

    // Preline UI
    "./node_modules/preline/dist/*.js",
  ],

  theme: {
    extend: {},
  },

  plugins: [require("preline/plugin")],
};
