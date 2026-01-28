// Toggle mobile menu
document.getElementById('menuToggle').addEventListener('click', function () {
    document.getElementById('navLinks').classList.toggle('show');
});

// Toggle main dropdowns (for mobile)
document.querySelectorAll('.dropbtn').forEach(btn => {
    btn.addEventListener('click', function(e){
        e.stopPropagation();
        let parent = this.parentElement;
        // close other dropdowns
        document.querySelectorAll('.dropdown').forEach(drop => {
            if(drop !== parent){
                drop.classList.remove('active');
            }
        });
        parent.classList.toggle('active');
    });
});

// Toggle sub-dropdowns (for mobile)
document.querySelectorAll('.sub-dropbtn').forEach(btn => {
    btn.addEventListener('click', function(e){
        e.stopPropagation();
        let parent = this.parentElement; // .sub-dropdown
        parent.classList.toggle('active');
    });
});

// Close all dropdowns when clicking outside
document.addEventListener('click', function(){
    document.querySelectorAll('.dropdown').forEach(drop => drop.classList.remove('active'));
    document.querySelectorAll('.sub-dropdown').forEach(sub => sub.classList.remove('active'));
});
