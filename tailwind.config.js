const defaultTheme = require('tailwindcss/defaultTheme');

module.exports = {
    darkMode: 'selector',
    purge: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        "./node_modules/flowbite/**/*.js",
        './public/assets/js/*.js',
    ],

    theme: {
        fontFamily: {
            PlayfairDisplay: ['IranSans'],
        },
        extend: {
            fontFamily: {
                sans: ['IranSans', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                '4xl': '40px',
            },
        },
    },

    plugins: [require('@tailwindcss/forms')],
};
