/** @type {{element : Element, goingRight : boolean}[]} */
let capsuleData = [];

/** @type {HTMLDivElement[]} */
const elemList = [...document.querySelectorAll(".capsule")];

function limit() {
    return window.innerWidth * 0.95; // 95vw
}

for (const index in elemList) {
    const capsule = elemList[index];

    capsule.style.marginLeft = `${Math.floor(Math.random() * 18 + 1)/20 * limit()}px`;
    capsule.querySelector("img").style.rotate = `${Math.floor(Math.random() * 360)}deg`

    if (parseFloat(capsule.style.marginLeft) > limit()/2 + 20) {
        capsule.querySelector(".capsule__data").classList.add("capsule__data--left")
    }
}

setInterval(() => {
    for (const capsule of elemList) {
        const img = capsule.querySelector("img");
        img.style.rotate = `${parseFloat(img.style.rotate) + 0.005}deg`;
    }
}, 1);