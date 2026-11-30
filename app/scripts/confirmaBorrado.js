document.querySelectorAll('.eliminarCliente').forEach(a => {
    a.addEventListener('click', (event) => {
        if(!confirm('¿Seguro que deseas eliminar este cliente?')){
            event.preventDefault()
        }
    })
})


