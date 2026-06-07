let admin = document.querySelector('.admin');


admin.addEventListener('click', (e) => {
    let connection = document.querySelector('.connection');
    if (connection.style.display = "none") {
        connection.style.display = "block";
        e.stopPropagation();
    }
})

window.addEventListener('click', (e) => {
    let connection = document.querySelector('.connection');
    if (e.target !== admin && !connection.contains(e.target)) {
        connection.style.display = "none";
    }
})