/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue"
  ],
  theme: {
    extend: {
      colors: {
        primary: '#FF0000',   // You can name and customize this
        accent: '#F59E0B'
      },
    },
  },
  plugins: [],
}
