    <footer>
        <div class=" text-center text-secondary ">
            <p>© 2026 ITUniversity</p>
        </div>
    </footer>

    <script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const theme = localStorage.getItem("theme") || "light";
        document.documentElement.setAttribute("data-bs-theme", theme);
        const changerTheme = () => {
            let newTheme = "light";
            const stored = localStorage.getItem('theme')
            if (stored == "light") {
                newTheme = "dark"
            }
            localStorage.setItem('theme', newTheme)
            document.documentElement.setAttribute('data-bs-theme', newTheme)
        }
    </script>
</body>

</html>