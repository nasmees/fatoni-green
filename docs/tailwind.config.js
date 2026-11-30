/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./index.html'],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#f0f9f4', 100: '#dcf2e7', 200: '#b9e4d0', 300: '#8dd3b4',
          400: '#5cb894', 500: '#2f9c74', 600: '#147a58', 700: '#0B5D3B',
          800: '#094a2f', 900: '#063a24', 950: '#042a19'
        }
      },
      fontFamily: {
        sans: ['Noto Sans Thai', 'sans-serif'],
        mono: ['JetBrains Mono', 'monospace']
      }
    }
  },
  plugins: []
};
