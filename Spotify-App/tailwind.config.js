/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./App.tsx",
    "./app/**/*.{js,jsx,ts,tsx}",
    "./components/**/*.{js,jsx,ts,tsx}",
    "./presentation/"
  ],
  presets:[require("nativewind/preset")],
  theme: {
    extend: {},
  },
  plugins: [],
}

