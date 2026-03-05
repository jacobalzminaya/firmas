if (typeof jQuery === 'undefined') {
    console.error('jQuery no está cargado. Asegúrate de incluirlo antes de script.js');
} else {
    $(document).ready(function () {
        // Actualizar el color del texto del título
        function updateTextColor() {
            const now = (Date.now() / 1000) % 25;
            const containerH1 = document.querySelector('.container h1');
            if (containerH1) {
                containerH1.style.color = now < 12 ? '#ffffff' : 'var(--text-dark)';
            }
        }
        setInterval(updateTextColor, 100);
        updateTextColor();

        // Mostrar/ocultar el formulario
        $("#addFormBtn").click(function () {
            console.log('Botón Agregar Página clicado');
            $("#addForm").toggleClass("hidden");
        });

        // Enviar formulario mediante AJAX
        $("#addForm").submit(function (event) {
            event.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: "POST",
                url: "add_page.php",
                data: formData,
                success: function (response) {
                    console.log('Página guardada:', response);
                    location.reload();
                },
                error: function (xhr, status, error) {
                    console.error('Error al guardar la página:', error);
                    alert("Hubo un error al guardar la página: " + error);
                }
            });
        });

        // Mostrar/ocultar menús desplegables
        $(".menu-btn").click(function () {
            console.log('Botón de menú clicado');
            $(this).siblings(".dropdown-menu").toggle();
        });

        // Ocultar menús desplegables al hacer clic fuera
        $(document).click(function (event) {
            if (!$(event.target).closest(".menu-btn, .dropdown-menu, #monitoriaBtn, #lactanciaBtn, #manejoBtn, #registroDropdownBtn, #monitoriaOptions, #lactanciaOptions, #manejoOptions, #registroOptions").length) {
                console.log('Clic fuera, ocultando submenús');
                $("#monitoriaOptions, #lactanciaOptions, #manejoOptions, #registroOptions, .dropdown-menu").hide();
            }
        });

        // Mostrar/ocultar submenús al hacer clic en botones
        $("#monitoriaBtn").click(function (e) {
            e.stopPropagation();
            console.log('Clic en monitoriaBtn');
            $("#monitoriaOptions").toggle();
            $("#lactanciaOptions, #manejoOptions, #registroOptions").hide(); // Añadido #registroOptions para ocultarlo
        });

        $("#lactanciaBtn").click(function (e) {
            e.stopPropagation();
            console.log('Clic en lactanciaBtn');
            $("#lactanciaOptions").toggle();
            $("#monitoriaOptions, #manejoOptions, #registroOptions").hide(); // Añadido #registroOptions para ocultarlo
        });

        $("#manejoBtn").click(function (e) {
            e.stopPropagation();
            console.log('Clic en manejoBtn');
            $("#manejoOptions").toggle();
            $("#monitoriaOptions, #lactanciaOptions, #registroOptions").hide(); // Añadido #registroOptions para ocultarlo
        });

        // MANEJADOR ESPECÍFICO PARA EL BOTÓN DE REGISTRO
        $("#registroDropdownBtn").click(function (e) {
            e.stopPropagation();
            console.log('Clic en registroDropdownBtn');
            $("#registroOptions").toggle(); // Toggles the specific dropdown for Registro
            $("#monitoriaOptions, #lactanciaOptions, #manejoOptions").hide(); // Hides other dropdowns
        });

        // Manejo del botón de cerrar sesión
        $("#signOutBtn").click(function (event) {
            event.preventDefault();
            console.log('Clic en signOutBtn');
            if (confirm("¿Estás seguro de que deseas cerrar sesión?")) {
                console.log('Cerrando sesión');
                window.location.href = "logout.php";
            }
        });

        // Redirecciones
        $(".container").click(function () {
            const linkId = $(this).data('link');
            if (linkId) {
                console.log('Clic en container, redirigiendo a:', linkId);
                window.open('redirect.php?id=' + linkId, '_blank');
            }
        });

        $("#separacionDeberesBtn").click(function () {
            console.log('Clic en separacionDeberesBtn');
            window.location.href = "redirect.php?id=monitoria";
        });

        $("#monitoriaLactanciaBtn").click(function () {
            console.log('Clic en monitoriaLactanciaBtn');
            alert("Has seleccionado Manejo de Lactancia.");
            window.location.href = "redirect.php?id=lactancia";
        });

        $("#monitoriaQuerellasBtn").click(function () {
            console.log('Clic en monitoriaQuerellasBtn');
            alert("Has seleccionado Manejo de Querellas.");
            window.location.href = "redirect.php?id=querellas";
        });

        $("#inventarioBtn").click(function () {
            console.log('Clic en inventarioBtn');
            alert("Has seleccionado Manejo de Inventario.");
            window.location.href = "redirect.php?id=lactancia";
        });

        $("#facturacionBtn").click(function () {
            console.log('Clic en facturacionBtn');
            alert("Has seleccionado Manejo de Facturación.");
            window.location.href = "redirect.php?id=facturaswic";
        });

        $("#empleadosBtn").click(function () {
            console.log('Clic en empleadosBtn');
            alert("Has seleccionado Manejo de Empleados.");
            window.location.href = "redirect.php?id=empleados";
        });

        $("#moodleBtn").click(function () {
            console.log('Clic en moodleBtn');
            alert("Has seleccionado Manejo de Moodle WIC Learning.");
            window.location.href = "redirect.php?id=moodle";
        });

        $("#soporteBtn").click(function () {
            console.log('Clic en soporteBtn');
            window.open('redirect.php?id=soporte_tecnico', '_blank');
        });

        // Manejador para #registroBtn (el botón interno)
        $("#registroBtn").click(function () {
            console.log('Clic en registroBtn');
            alert("Has seleccionado Registro Demográfico.");
            window.location.href = "redirect.php?id=registro_demografico";
        });

        // Eliminar registros
        $(".delete").click(function (event) {
            event.preventDefault();
            var id = $(this).data('id');
            console.log('Clic en eliminar, ID:', id);
            if (id === 'monitor_clinics') {
                alert("El enlace 'Monitor de Clínicas' no se puede eliminar ya que es un enlace fijo.");
                return;
            }
            if (confirm("¿Estás seguro de que quieres eliminar este registro?")) {
                $.ajax({
                    type: "POST",
                    url: "delete_page.php",
                    data: {id: id},
                    success: function (response) {
                        console.log('Página eliminada:', response);
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error('Error al eliminar la página:', error);
                        alert("Hubo un error al eliminar la página: " + error);
                    }
                });
            }
        });
    });

    // Código adicional para el header
    $(document).ready(function() {
        $(document).mousemove(function(event) {
            if (event.pageY < 50) {
                $('.main-header').addClass('show');
            } else {
                $('.main-header').removeClass('show');
            }
        });
    });
}