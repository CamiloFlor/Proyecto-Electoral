const cajas = document.querySelectorAll('.tipo-box');
const barras = document.querySelectorAll('.barra');

cajas.forEach(caja => {
    caja.addEventListener('click', () => {

        // activar box
        cajas.forEach(c => c.classList.remove('activo'));
        caja.classList.add('activo');

        const tipo = caja.dataset.tipo;

        barras.forEach(barra => {
            let valor = Math.floor(Math.random() * 100) + 20;

            if (tipo === 'preconteo') {
                barra.style.height = valor + 'px';
                barra.style.background = '#3498db';
            }

            if (tipo === 'conteo') {
                barra.style.height = (valor + 40) + 'px';
                barra.style.background = '#27ae60';
            }

            if (tipo === 'diferencia') {
                barra.style.height = Math.abs(valor - 50) + 'px';
                barra.style.background = '#e74c3c';
            }
        });

    });
});
