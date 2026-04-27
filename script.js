 <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        // Mobile Menu Toggle
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        btn.addEventListener('click', () => menu.classList.toggle('hidden'));

        // AJAX Contact Form Submission
        document.getElementById('contactForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('submitBtn');
            const responseDiv = document.getElementById('formResponse');
            
            btn.innerText = "Sending...";
            btn.disabled = true;

            const formData = new FormData(e.target);
            try {
                const response = await fetch('process.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.text();
                responseDiv.innerHTML = `<span class="text-green-400">${result}</span>`;
                e.target.reset();
            } catch (error) {
                responseDiv.innerHTML = `<span class="text-red-400">Error sending message.</span>`;
            }
            btn.innerText = "Send Message";
            btn.disabled = false;
        });
    </script>