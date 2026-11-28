<!-- Footer Section -->
<section class="footer-section">
    <div class="container">
        <p>
            📚 Online Library Management System | Designed by 
            <b>RJ</b> | &copy; <?php echo date("Y"); ?>
        </p>
    </div>
</section>

<!-- JS Links -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
    /* Ensure full height for body */
    html, body {
        height: 100%;
        margin: 0;
        display: flex;
        flex-direction: column;
    }

    /* Main content should take remaining height */
    .content-wrapper {
        flex: 1;
    }

    /* Footer Styling */
    .footer-section {
        background: #1a1a1a;
        color: white;
        padding: 12px 0;
        text-align: center;
        border-top: 3px solid #ff9800;
        font-size: 14px;
        width: 100%;
        margin-top: auto; /* Sticks to bottom */
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.3);
    }

    .footer-section p {
        margin: 0;
        font-size: 15px;
    }

    .footer-section b {
        color: #ff9800;
    }
</style>
