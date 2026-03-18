/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.html',
    './*.php',
    './templates/**/*.php',
    './admin/**/*.php',
    './assets/js/**/*.js',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
        tech: ['Orbitron', 'sans-serif'],
      },
      colors: {
        brand: {
          dark: '#0a0e1a',
          blue: '#0066cc',
          cyan: '#00d4ff',
          green: '#00ff88',
          accent: '#1e3a8a',
        },
      },
      animation: {
        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
        'glow': 'glow 2s ease-in-out infinite alternate',
      },
      keyframes: {
        glow: {
          from: { boxShadow: '0 0 10px #0066cc, 0 0 20px #0066cc' },
          to: { boxShadow: '0 0 20px #00d4ff, 0 0 30px #00d4ff' },
        },
      },
    },
  },
  plugins: [],
}
