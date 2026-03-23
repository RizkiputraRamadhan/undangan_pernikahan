function scrollToTop() {
  const container = document.getElementById("submittedData");
  if (container) container.scrollTo({ top: -1000 });
}

document.getElementById("rsvpForm").addEventListener("submit", function (e) {
  e.preventDefault();
  const form = this;
  const msg  = document.getElementById("rsvpMsg");
  const data = new FormData(form);

  fetch('rsvp.php', { method: 'POST', body: data })
    .then(r => r.json())
    .then(res => {
      msg.style.display = 'block';
      if (res.status === 'success') {
        msg.style.background = '#d4edda';
        msg.style.color = '#155724';
        msg.innerText = '✅ ' + res.message;
        form.reset();
      } else {
        msg.style.background = '#f8d7da';
        msg.style.color = '#721c24';
        msg.innerText = '❌ ' + res.message;
      }
      setTimeout(() => msg.style.display = 'none', 3000);
    });
});

const audio = document.getElementById("myAudio");
const playButton = document.getElementById("playButton");

playButton.addEventListener("click", () => {
  if (audio.paused) {
    audio.play();
    playButton.classList.add("playing");
    playButton.classList.remove("paused");
  } else {
    audio.pause();
    playButton.classList.add("paused");
    playButton.classList.remove("playing");
  }
});

let slideIndex = 1;

function showSlide(n) {
  const slides = document.querySelectorAll(".mySlide");
  if (n > slides.length) slideIndex = 1;
  else if (n < 1) slideIndex = slides.length;
  slides.forEach(s => s.style.display = "none");
  slides[slideIndex - 1].style.display = "block";
}

showSlide(slideIndex);

function plusSlide(n) {
  showSlide(slideIndex += n);
}

function copyRek(id, btn) {
  const text = document.getElementById(id).innerText;
  const iconCopy = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>`;
  const iconCheck = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 15 2 2 4-4"/><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>`;
  navigator.clipboard.writeText(text).then(() => {
    btn.innerHTML = iconCheck;
    setTimeout(() => btn.innerHTML = iconCopy, 2000);
  });
}
