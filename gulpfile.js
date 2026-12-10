// Front-end build: SCSS -> assets/css, JS (webpack) -> assets/js
const gulp = require('gulp'),
    sass = require('gulp-sass')(require('sass')),
    rename = require('gulp-rename'),
    cleanCSS = require('gulp-clean-css'),
    uglify = require('gulp-uglify'),
    sourcemaps = require('gulp-sourcemaps'),
    autoprefixer = require('gulp-autoprefixer'),
    fileInclude = require('gulp-file-include'),
    size = require('gulp-size'),
    webpack = require('webpack-stream'),
    del = require('del'),
    webpackConfig = require("./webpack.config.js");

const paths = {
    html: {
        folder: ['layout/**/**/*.html'],
        src: ['layout/index.html'],
    },
    styles: {
        src: ['src/styles/styles.scss'],
        watch: ['src/styles/**/*.scss'],
        dest: 'assets/css/'
    },
    scripts: {
        src: ['node_modules/babel-polyfill/dist/polyfill.js', 'src/scripts/**/*.js'],
        dest: 'assets/js/'
    },
}

function clean() {
    return del(['assets/css/*', 'assets/js/*'])
}

function includeHtml(cb) {
    gulp.src(paths.html.src)
        .pipe(fileInclude({
            prefix: '@@',
            basepath: '@file'
        }))
        .pipe(gulp.dest('./'));
    cb();
}

function styles() {
    return gulp.src(paths.styles.src)
        .pipe(sourcemaps.init())
        .pipe(sass({
            outputStyle: 'compressed',
            includePaths: ['./node_modules/bootstrap/scss']
        }).on('error', sass.logError))
        .pipe(autoprefixer({
            cascade: false
        }))
        .pipe(cleanCSS({
            level: 2
        }))
        .pipe(rename({
            suffix: '.min'
        }))
        .pipe(sourcemaps.write('.'))
        .pipe(size({
            showFiles: true
        }))
        .pipe(gulp.dest(paths.styles.dest))
}

function scripts() {
    return gulp.src(paths.scripts.src)
        .pipe(webpack(webpackConfig.dev))
        .pipe(size({
            showFiles: true
        }))
        .pipe(gulp.dest(paths.scripts.dest))
}

function scriptsProd() {
    return gulp.src(paths.scripts.src)
        .pipe(webpack(webpackConfig.prod))
        .pipe(uglify())
        .pipe(size({
            showFiles: true
        }))
        .pipe(gulp.dest(paths.scripts.dest))
}

function watch() {
    gulp.watch(paths.styles.watch, styles)
    gulp.watch(paths.scripts.src, scripts)
    // gulp.watch(paths.html.folder, includeHtml)
}

// Tasks you can run by name: gulp clean, gulp styles, gulp scripts, gulp watch
exports.clean = clean
// exports.html = includeHtml
exports.styles = styles
exports.scripts = scripts
exports.watch = watch

// `gulp` builds and watches; `gulp prod` (npm run build) makes the minified build
exports.default = gulp.series(clean, gulp.parallel(styles, scripts), watch)
exports.prod = gulp.series(clean, gulp.parallel(styles, scriptsProd))