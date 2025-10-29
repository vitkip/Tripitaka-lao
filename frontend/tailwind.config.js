/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{vue,js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        // Light Theme
        light: {
          primary: '#FFFFFF',
          secondary: '#F9FAFB',
          text: '#1F2937',
          'text-secondary': '#6B7280',
          accent: '#F59E0B',
          border: '#E5E7EB',
        },
        // Dark Theme
        dark: {
          primary: '#1F2937',
          secondary: '#111827',
          text: '#F9FAFB',
          'text-secondary': '#D1D5DB',
          accent: '#F59E0B',
          border: '#374151',
        },
        // Sepia Theme
        sepia: {
          primary: '#F4F1E8',
          secondary: '#E8E2D0',
          text: '#5C4A2F',
          'text-secondary': '#8B7355',
          accent: '#C4943B',
          border: '#D4CAB8',
        },
        // Buddhist Gold
        gold: {
          50: '#FFFBEB',
          100: '#FEF3C7',
          200: '#FDE68A',
          300: '#FCD34D',
          400: '#FBBF24',
          500: '#F59E0B',
          600: '#D97706',
          700: '#B45309',
          800: '#92400E',
          900: '#78350F',
        },
      },
      fontFamily: {
        'lao': ['Noto Sans Lao', 'sans-serif'],
        'phetsarath': ['Phetsarath OT', 'sans-serif'],
        'saysettha': ['Saysettha OT', 'sans-serif'],
      },
    },
  },
  plugins: [],
}
