<script src="Assets/js/core_script.js"></script>
<script>
    // Override timer dengan tanggal dari database
    document.addEventListener("DOMContentLoaded", () => {
        const timer_ = <?= strtotime($setting['tanggal_akad']) ?>;
        const flipdown = new FlipDown(timer_);
        flipdown.start();
        flipdown.ifEnded(() => {
            document.querySelector(".flipdown").innerHTML = `<h2>Hari Bahagia Telah Tiba 🎉</h2>`;
        });
    });
</script>