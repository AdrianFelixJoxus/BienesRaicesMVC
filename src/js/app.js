

document.addEventListener("DOMContentLoaded", function () {

    eventListeners();
    darkMode();
    alerta();
})

function darkMode() {

    const prefiereDarkMode = window.matchMedia("(prefers-color-scheme: dark)");

    // console.log(prefiereDarkMode.matches);

    if(prefiereDarkMode.matches) {
        document.body.classList.add("dark-mode");
    } else {
        document.body.classList.remove("dark-mode");
    }

    prefiereDarkMode.addEventListener("change", function() {
        if(prefiereDarkMode.matches) {
        document.body.classList.add("dark-mode");
        } else {
            document.body.classList.remove("dark-mode");
        }
    })

    const botonDarkMode = document.querySelector(".dark-mode-boton");

    botonDarkMode.addEventListener("click", function() {
        document.body.classList.toggle("dark-mode");
    });
}

function eventListeners() {
    const mobileMenu = document.querySelector(".mobile-menu");

    mobileMenu.addEventListener("click", navegacionResponsive);

    // Muestra campos condicionales
    const metodoContacto = document.querySelectorAll("input[name='contacto']");

    metodoContacto.forEach(function(e) {
        e.addEventListener("click", mostrarMetodosContacto);
    });
}

function navegacionResponsive(e) {
    const navegacion = document.querySelector(".navegacion");

    if(!navegacion.classList.contains("mostrar")) {
        navegacion.classList.add("mostrar");
    } else {
        navegacion.classList.remove("mostrar");
    }
    
}

function alerta() {
    const alertas = document.querySelectorAll(".alerta");
    
    alertas.forEach(function(alerta) {
        setTimeout(() => {
        alerta.remove()
       
        },3000);
    }) 
    
}

function mostrarMetodosContacto(e) {
   const contactoDiv = document.querySelector("#contacto");
   
   
   if(e.target.id === "contactar-telefono") {
    contactoDiv.innerHTML = `
        <label for="telefono">Ingresar Numero:</label>
        <input type="tel" placeholder="Tu Teléfono" id="telefono" name="telefono">
    
        <p>eliga la fecha y la hora para ser contactado</p>

        <label for="fecha">fecha:</label>
        <input type="date" id="fecha" name="fecha">
        
        <label for="hora">Hora:</label>
        <input type="time" id="hora" min="09:00" max="18:00" name="hora">
    `;
   } else {
    contactoDiv.innerHTML = `
        <label for="email">Tú E-mail:</label>
        <input type="email" placeholder="Tu Email" id="email" name="email" required>
    `;
   }
}