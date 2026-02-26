const logo = document.querySelector('.main_logo');

logo.addEventListener("click", function () {
    window.location.href = "/dashboard";
});


const thumb_img = document.querySelectorAll(".thumb_image");

const main_img = document.querySelector(".main_image");

thumb_img.forEach(thumb => {
thumb.addEventListener('click',()=>{
    main_img.setAttribute('src',thumb.getAttribute('src'));
                    });

});


    setTimeout(function() {
        var msg = document.getElementById('success_msg');
        if(msg){
            msg.style.opacity = '0'; 
            setTimeout(() => msg.remove(), 500); 
        }
    }, 2000); 




