 document.addEventListener("DOMContentLoaded",()=>{
    document.querySelectorAll(".field input").forEach(input=>{
        if(input.value!==""){
            input.classList.add("filled");
        }
    });
});
