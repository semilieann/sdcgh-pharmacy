const year = new Date();
const copyright = document.querySelector('#copyrightyear');

if (copyright) {
    copyright.innerHTML = `Copyright © ${year.getFullYear()} SDCG Hospital | Design: Toaplete`;
}