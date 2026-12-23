/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
      },
      colors: {
        primary: {
          50: '#f5f0ff',
          100: '#ede4ff',
          200: '#d4c4ff',
          300: '#b8a9ff',
          400: '#8b5cf6',
          500: '#6a2be2',
          600: '#5b21d6',
          700: '#4c1d95',
          800: '#3b1580',
          900: '#2d1b4e',
        },
        dark: {
          DEFAULT: '#1a1025',
          soft: '#2d1b4e',
        },
      },
      borderRadius: {
        'xl': '0.75rem',
        '2xl': '1rem',
        '3xl': '1.5rem',
      },
      animation: {
        'fade-up': 'fadeUp 0.5s ease-out',
        'fade-in': 'fadeIn 0.5s ease-out',
        'scale-in': 'scaleIn 0.4s ease-out',
        'float': 'float 6s ease-in-out infinite',
        'pulse-glow': 'pulseGlow 2s ease-in-out infinite',
        'bounce-dot': 'bounceDot 1.2s ease-in-out infinite',
      },
      keyframes: {
        fadeUp: {
          '0%': { opacity: '0', transform: 'translateY(16px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        scaleIn: {
          '0%': { opacity: '0', transform: 'scale(0.95)' },
          '100%': { opacity: '1', transform: 'scale(1)' },
        },
        float: {
          '0%, 100%': { transform: 'translateY(0px) scale(1)' },
          '50%': { transform: 'translateY(-20px) scale(1.05)' },
        },
        pulseGlow: {
          '0%, 100%': { boxShadow: '0 20px 60px rgba(0, 0, 0, 0.15)' },
          '50%': { boxShadow: '0 20px 80px rgba(255, 255, 255, 0.2)' },
        },
        bounceDot: {
          '0%, 80%, 100%': { transform: 'scale(0.6)', opacity: '0.4' },
          '40%': { transform: 'scale(1)', opacity: '1' },
        },
      },
      backgroundImage: {
        'primary-gradient': 'linear-gradient(135deg, #6a2be2, #8b5cf6)',
        'primary-gradient-reverse': 'linear-gradient(135deg, #8b5cf6, #6a2be2)',
        'hero-gradient': 'linear-gradient(135deg, #6a2be2 0%, #a855f7 50%, #c084fc 100%)',
      },
    },
  },
  plugins: [],
}