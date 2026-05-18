/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{vue,js,ts}'],
  theme: {
    extend: {
      colors: {
        primary: '#1b99e8',
        'primary-dark': '#1585cc',
        'footer-dark': '#11141a',
        'social-bg': '#1f2937',
        'figma-yellow': '#ffcd00',
        'impact-bg': '#e6f5ff',
        'panel-tint': 'rgba(27, 153, 232, 0.06)',
        'donate-blue': '#22a3f4',
      },
      fontFamily: {
        onest: ['Onest', 'system-ui', 'sans-serif'],
        sans: ['Inter', 'system-ui', 'sans-serif'],
        serif: ['Lora', 'Georgia', 'serif'],
      },
    },
  },
  plugins: [],
}
