//ايفونة الرسائل
let messagesarea = document.getElementById("messages-area");
let messagecontainer =document.getElementById("message-container");
messagecontainer.addEventListener('click',function(){
   messagesarea.style.display = messagesarea.style.display ==="block"? "none" : "block";
});
//slider and content
let content= document.querySelector("#content");
let sidebar= document.querySelector("#sidebar");
let sidebar_toggle = document.getElementById("sidebar-toggle");


sidebar_toggle.addEventListener(("click"),()=>{
    let sidebarwidth =window.getComputedStyle(sidebar).width;
    if(sidebarwidth==="250px"){
        sidebar.style.width="0";
        content.style.marginRight="0";
    }
    else{
        sidebar.style.width="250px";
        content.style.marginRight="250px"
    }
});

