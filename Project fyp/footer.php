</main>

<head>
 <style>
/* Pastikan body guna flex layout dan isi penuh skrin */
html, body {
    height: 100%;
    margin: 0;
    display: flex;
    flex-direction: column;
}

/* Main ambil semua ruang tengah antara header dan footer */
main {
    flex: 1;
}

/* Footer styling */
.footer-custom {
    background: linear-gradient(90deg, #6a1b9a, #9c27b0);
    box-shadow: 0 4px 4px rgba(0,0,0,0.1);
    text-align: center;
    color: purple;
    padding: 10px 5px;
    font-size: 0.95rem;
    font-weight: 500;
    border-top: 1px solid rgba(160, 160, 160, 0.1);
    position: relative;
    z-index: 10;
}

/* Responsive */
@media (max-width: 600px) {
    .footer-custom {
        font-size: 0.8rem;
        padding: 8px;
    }
}
</style>
</head>

<footer class="footer-custom">
    <p>&copy; <?= date("Y") ?> Sri Seroja Aromatics. All rights reserved.</p>
</footer>

</body>
</html>
