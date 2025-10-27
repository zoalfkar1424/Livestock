const path = require('path')

module.exports = {
    reactScriptsVersion: "react-scripts",
    style: {
        sass: {
            loaderOptions: {
                sassOptions: {
                    includePaths: ['node_modules', 'src/assets']
                }
            }
        },
        postcss: {
            plugins: [require('postcss-rtl')()]
        }
    },
    webpack: {
        alias: {
          '@src': path.resolve(__dirname, `src/libs`),
          '@assets': path.resolve(__dirname, `src/libs/@core/assets`),
          '@components': path.resolve(__dirname, `src/libs/@core/components`),
          '@layouts': path.resolve(__dirname, `src/libs/@core/layouts`),
          '@styles': path.resolve(__dirname, `src/libs/@core/scss`),
          '@modules': path.resolve(__dirname, `src/libs/modules`),
          '@store': path.resolve(__dirname, `src/libs/redux`),
          '@configs': path.resolve(__dirname, `src/libs/configs`),
          '@utils': path.resolve(__dirname, `src/libs/utility/Utils`),
          '@hooks': path.resolve(__dirname, `src/libs/utility/hooks`),
          '@node_modules': path.resolve(__dirname, 'node_modules'),
          '@csrc': path.resolve(__dirname, 'src'),
          '@cmodules': path.resolve(__dirname, 'src/modules'),
          'bootstrap/dist/css/bootstrap.min.css': path.resolve(__dirname, 'src/assets/scss/empty.css'),
          jquery: path.resolve(__dirname, 'node_modules/jquery/dist/jquery'),
          '@devModules': path.resolve(__dirname, `src/modules`),
          '@fwsrc': path.resolve(__dirname, 'src'),
          '@authModule': path.resolve(__dirname, `src/modules/user`)
        }
    }
}
