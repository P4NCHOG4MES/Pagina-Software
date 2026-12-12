const login = document.querySelector('.login')
const loginlink = document.querySelector('.login-link')
const registrarlink = document.querySelector('.registrar-link')


registrarlink.addEventListener('click', ()=> {
    login.classList.add('active');
})

loginlink.addEventListener('click', ()=> {
    login.classList.remove('active');
})