document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navList = document.querySelector('.nav-list');

    menuToggle.addEventListener('click', function() {
        navList.style.display = navList.style.display === 'block' ? 'none' : 'block';
    });
});


document.addEventListener('DOMContentLoaded', function() {
    const a_link_in_listItems = document.querySelectorAll('a');

    a_link_in_listItems.forEach(function(item) {
        item.addEventListener('mouseover', function() {
            item.style.color = 'red'; // Use 'item' instead of 'listItem'
        });

        item.addEventListener('mouseout', function() {
            item.style.color = ''; // Reset color on mouse out
        });
    });
});

const menuToggle = document.querySelector('.menu-toggle');

menuToggle.addEventListener('mouseenter', function() {
    menuToggle.style.color = '#ffcc00'; // تغيير لون النص عند تمرير المؤشر
});

menuToggle.addEventListener('mouseleave', function() {
    menuToggle.style.color = 'white'; // إعادة اللون الأصلي عند خروج المؤشر
});
