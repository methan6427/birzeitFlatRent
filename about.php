<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
require_once 'includes/database.inc.php';
require_once 'includes/footer.php';


session_start();
displayHeader("About Us");
?>

<main>
    <h2>About Us</h2>
    <section>
        <h3>The Agency</h3>
        <p>Birzeit Flat Rent was established in 2024 to help customers and owners connect easily and efficiently. Our mission is to provide the best rental experience in Birzeit.</p>
    </section>
    
    <section>
        <h3>The City</h3>
        <p>Birzeit is a Palestinian town in the central West Bank, 10 km north of Ramallah.</p>
    </section>
    
    <section>
        <h3>Main Business Activities</h3>
        <ul>
            <li>Flat rental service</li>
            <li>Property listings</li>
            <li>Customer support and management</li>
            <li>Owner services and support</li>
        </ul>
    </section>
</main>

<?php
displayFooter();
?>