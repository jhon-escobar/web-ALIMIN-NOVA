// Espera a que el DOM (Document Object Model) esté completamente cargado
document.addEventListener('DOMContentLoaded', () => {

    // =======================================================
    // 1. LÓGICA DE NOTIFICACIONES (Mensajes de Éxito/Error)
    // =======================================================

    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    const projectRoot = '/PROYECTO-WEB/'; // Define la raíz de tu proyecto

    if (status) {
        const messageBox = document.createElement('div');
        // Estilos para el mensaje flotante (puedes mover esto a CSS después)
        messageBox.style.cssText = `
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            padding: 15px 30px;
            z-index: 10000;
            border-radius: 8px;
            color: #fff;
            font-size: 18px;
            text-align: center;
            opacity: 1;
            transition: opacity 0.5s ease-in-out;
        `;
        
        let message = '';
        let bgColor = '';
        let redirectDelay = 0; 
        let finalRedirectUrl = null;
        let isSuccess = false;

        switch (status) {
            case 'registration_success':
                message = '✅ ¡Cuenta creada con éxito! Puedes iniciar sesión.';
                bgColor = '#4CAF50'; // Verde
                redirectDelay = 3000; 
                finalRedirectUrl = `${projectRoot}html/project1.html`; // Vuelve al formulario
                isSuccess = true;
                break;
            case 'login_success':
                message = '🎉 ¡Has iniciado sesión con éxito! Redirigiendo al Dashboard...';
                bgColor = '#2196F3'; // Azul
                redirectDelay = 2000; 
                finalRedirectUrl = `${projectRoot}html/project1.html`; // Redirige al dashboard
                isSuccess = true;
                break;
            case 'error':
                const errorCode = urlParams.get('code');
                message = '❌ Ha ocurrido un error inesperado.';
                if (errorCode === 'invalid_credentials') message = '❌ Correo o contraseña incorrectos.';
                else if (errorCode === 'email_exists') message = '❌ El correo ya está registrado.';
                else if (errorCode === 'empty_fields') message = '❌ Debes llenar todos los campos.';
                
                bgColor = '#F44336'; // Rojo
                redirectDelay = 5000; 
                break;
            default:
                return; // No hacer nada si el estado no es reconocido
        }

        messageBox.textContent = message;
        messageBox.style.backgroundColor = bgColor;
        document.body.appendChild(messageBox);
        
        // Ocultar mensaje y redirigir
        setTimeout(() => {
            messageBox.style.opacity = '0';
            if (isSuccess && finalRedirectUrl) {
                // Si es un éxito, redirige a la página final.
                window.location.href = finalRedirectUrl;
            } else {
                 // Si fue un error o solo un mensaje, elimínalo de la vista.
                 messageBox.remove();
            }
        }, redirectDelay);
        
        // Limpiar la URL para que el mensaje no reaparezca si el usuario recarga
        if (history.replaceState) {
            const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
            history.replaceState({path:cleanUrl},'',cleanUrl);
        }
    }


    // =======================================================
    // 2. LÓGICA DE MODALES Y INTERSECTION OBSERVER (CONSOLIDADA)
    // =======================================================
    
    // --- Lógica del Intersection Observer (Animación por Scroll) ---
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            } else {
                entry.target.classList.remove('visible');
            }
        });
    }, { threshold: 0.1 }); // Se agregó un threshold para que la animación se dispare antes

    document.querySelectorAll('.animar-scroll').forEach((el) => observer.observe(el));


    // --- Lógica de Modales ---
    const botonLogin = document.querySelector('.boton-inicio-sesion');
    const modalLogin = document.getElementById('modal-login');
    const modalRegistro = document.getElementById('modal-registro');
    const abrirRegistro = document.getElementById('abrir-registro'); // Enlace para ir a registro
    const abrirLogin = document.querySelector('.enlace-login'); // Enlace para ir a login

    // Muestra el modal de inicio de sesión
    if (botonLogin && modalLogin) {
        botonLogin.addEventListener('click', () => {
            modalLogin.style.display = 'flex';
        });
    }

    // Función para cerrar modales al hacer clic fuera
    const closeModal = (e) => {
        if (e.target === modalLogin || e.target === modalRegistro) {
            if (modalLogin) modalLogin.style.display = 'none';
            if (modalRegistro) modalRegistro.style.display = 'none';
        }
    };
    if (modalLogin) modalLogin.addEventListener('click', closeModal);
    if (modalRegistro) modalRegistro.addEventListener('click', closeModal);

    // Muestra el modal de registro
    if (abrirRegistro && modalLogin && modalRegistro) {
        abrirRegistro.addEventListener('click', (e) => {
            e.preventDefault();
            modalLogin.style.display = 'none';
            modalRegistro.style.display = 'flex';
        });
    }

    // Muestra el modal de inicio de sesión
    if (abrirLogin && modalLogin && modalRegistro) {
        abrirLogin.addEventListener('click', (e) => {
            e.preventDefault();
            modalRegistro.style.display = 'none';
            modalLogin.style.display = 'flex';
        });
    }
});