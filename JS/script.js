document.addEventListener('DOMContentLoaded' , () => {
    const hamburguesa = document.getElementById('btn-menu');
    const navmenu = document.querySelector('.navmenu');
    const navLinks = document.querySelectorAll('.navmenu a');


    //1. abrir y cerrar el menu al hacer click en el boton de hamburguesa
    hamburguesa.addEventListener('click', () => {
        hamburguesa.classList.toggle('active');
        navmenu.classList.toggle('active');
    });

    //2. cerrar el menu cuando el usuario hace click en cualquier enlace
    navLinks.forEach(Link => {
        Link.addEventListener('click', () =>{
            hamburguesa.classList.remove('active');
            navmenu.classList.remove('active');
        });

    });


    //3. opcional cerrar el menu al hacer click fuera de la barra de navegacion
    document.addEventListener('click', (e) => {
        if(!hamburguesa.contains(e.target)&& !navmenu.contains(e.target)){
             hamburguesa.classList.remove('active');
            navmenu.classList.remove('active');
        };

    });

});