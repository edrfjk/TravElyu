//features
document.addEventListener("DOMContentLoaded", function () {
    const features = document.querySelectorAll(".feature");
    let index = 0;
    const featureCount = features.length;
    const showDuration = 3000; // 3 seconds per transition

    function showNextFeatures() {
        features.forEach((feature) => feature.classList.remove("active"));

        for (let i = 0; i < 3; i++) {
            let featureIndex = (index + i) % featureCount;
            features[featureIndex].classList.add("active");
        }

        index = (index + 3) % featureCount;
    }

    showNextFeatures();
    setInterval(showNextFeatures, showDuration);
});

//popuser
document.addEventListener("DOMContentLoaded", function () {
    const userIcon = document.getElementById("userIcon");
    const userDropdown = document.getElementById("userDropdown");

    // Toggle dropdown on icon click
    userIcon.addEventListener("click", function (event) {
        event.preventDefault();
        userDropdown.classList.toggle("active");
    });

    // Close dropdown when clicking outside
    document.addEventListener("click", function (event) {
        if (!userIcon.contains(event.target) && !userDropdown.contains(event.target)) {
            userDropdown.classList.remove("active");
        }
    });
});






// places slider
let items = document.querySelectorAll('.slider .list .item');
let next = document.getElementById('next');
let prev = document.getElementById('prev');
let thumbnails = document.querySelectorAll('.thumbnail .item');

// config param
let countItem = items.length;
let itemActive = 0;
// event next click
next.onclick = function(){
    itemActive = itemActive + 1;
    if(itemActive >= countItem){
        itemActive = 0;
    }
    showSlider();
}
//event prev click
prev.onclick = function(){
    itemActive = itemActive - 1;
    if(itemActive < 0){
        itemActive = countItem - 1;
    }
    showSlider();
}
// auto run slider
let refreshInterval = setInterval(() => {
    next.click();
}, 5000)
function showSlider(){
    // remove item active old
    let itemActiveOld = document.querySelector('.slider .list .item.active');
    let thumbnailActiveOld = document.querySelector('.thumbnail .item.active');
    itemActiveOld.classList.remove('active');
    thumbnailActiveOld.classList.remove('active');

    // active new item
    items[itemActive].classList.add('active');
    thumbnails[itemActive].classList.add('active');
    setPositionThumbnail();

    // clear auto time run slider
    clearInterval(refreshInterval);
    refreshInterval = setInterval(() => {
        next.click();
    }, 5000)
}
function setPositionThumbnail () {
    let thumbnailActive = document.querySelector('.thumbnail .item.active');
    let rect = thumbnailActive.getBoundingClientRect();
    if (rect.left < 0 || rect.right > window.innerWidth) {
        thumbnailActive.scrollIntoView({ behavior: 'smooth', inline: 'nearest' });
    }
}

// click thumbnail
thumbnails.forEach((thumbnail, index) => {
    thumbnail.addEventListener('click', () => {
        itemActive = index;
        showSlider();
    })
})


//inbox
document.addEventListener("DOMContentLoaded", function () {
    const inboxPopup = document.getElementById("inboxPopup");
    const inboxOverlay = document.getElementById("inboxOverlay");

    // Open Inbox Popup
    document.querySelector("#userDropdown a[href='inbox.html']").addEventListener("click", function (event) {
        event.preventDefault();
        openInbox();
    });

    // Close Inbox when clicking outside
    inboxOverlay.addEventListener("click", closeInbox);
});

function openInbox() {
    document.getElementById("inboxPopup").style.display = "block";
    document.getElementById("inboxOverlay").style.display = "block";
}

function closeInbox() {
    document.getElementById("inboxPopup").style.display = "none";
    document.getElementById("inboxOverlay").style.display = "none";
}
