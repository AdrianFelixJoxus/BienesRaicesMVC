import path from "path";
import fs from "fs";
import { glob } from "glob";
import {src, dest, watch, series} from "gulp";
import * as dartSass from "sass"; // todas las dependencias de sass
import gulpSass from "gulp-sass"; // Union entre gulp y sass

const sass = gulpSass(dartSass);

import terser from "gulp-terser";
import sharp from "sharp";

export function js(done) {

    src("src/js/**/*.js")
        .pipe(terser())
        .pipe(dest("public/build/js"));

    done();
}

export function css( done ) {

    src("src/scss/app.scss", {sourcemaps:true})//Ubica el archivo
    .pipe(sass({
        outputStyle: "compressed"
    }).on( "error",sass.logError) ) // Aplica sass
    .pipe(dest("public/build/css", {sourcemaps: "."})) // ubica el destino donde queremos almacenarlo

    done();
}

export async function crop(done) { // Modificar el tama;o de las imagenes
    const inputFolder = 'src/img/full'
    const outputFolder = 'public/src/img/thumb';
    const width = 250;
    const height = 180;
    if (!fs.existsSync(outputFolder)) {
        fs.mkdirSync(outputFolder, { recursive: true })
    }
    const images = fs.readdirSync(inputFolder).filter(file => {
        return /\.(jpg)$/i.test(path.extname(file));
    });
    try {
        images.forEach(file => {
            const inputFile = path.join(inputFolder, file)
            const outputFile = path.join(outputFolder, file)
            sharp(inputFile) 
                .resize(width, height, {
                    position: 'centre'
                })
                .toFile(outputFile)
        });

        done()
    } catch (error) {
        console.log(error)
    }
}// Funcion para imagenes mas chicas

export async function imagenes(done) {
    const srcDir = 'src/img';// En donde se encuentran las imagenes
    const buildDir = 'public/build/img';// Lugar donde se almacenaran las imagenes convertidas
    const images =  await glob('src/img/**/*{jpg,png}')

    images.forEach(file => {
        const relativePath = path.relative(srcDir, path.dirname(file));
        const outputSubDir = path.join(buildDir, relativePath);
        procesarImagenes(file, outputSubDir);
    });
    done();
}// Esta funcion se va a encargar de buscar las imagenes

function procesarImagenes(file, outputSubDir) {
    if (!fs.existsSync(outputSubDir)) {
        fs.mkdirSync(outputSubDir, { recursive: true })
    }
    const baseName = path.basename(file, path.extname(file))
    const extName = path.extname(file)
    const outputFile = path.join(outputSubDir, `${baseName}${extName}`)
    const outputFileWebp = path.join(outputSubDir, `${baseName}.webp`)
    const outputFileAvif = path.join(outputSubDir,`${baseName}.avif`)

    const options = { quality: 100 }
    sharp(file).jpeg(options).toFile(outputFile)
    sharp(file).webp(options).toFile(outputFileWebp)
    sharp(file).avif().toFile(outputFileAvif)
    
}// encargada de procesarlas    

export function dev() { // Watch pero en gulp file
    watch("src/scss/**/*.scss",css);// El primero observa el archivo por cambios y el segundo ejecuta esa funcion // Ira buscando en todas las carpeta y en todos los archivos con la extension de SCSS
    watch("src/js/**/*.js",js);
    watch("src/img/**/*.{png, jpg}",imagenes);
}

export default series( js, css, imagenes, dev);