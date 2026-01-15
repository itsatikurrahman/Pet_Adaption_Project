<?php include 'header.php'; ?>

<div style="text-align: center; padding: 50px 0;">
    <h1 style="font-size: 3rem; color: var(--primary-color);">Find Your New Best Friend</h1>
    <p style="font-size: 1.2rem; margin-bottom: 30px;">Thousands of pets are waiting for a loving home. Adopt today!</p>
    
    <img src="https://images.unsplash.com/photo-1450778869180-41d0601e046e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
         alt="Cute Pets" 
         style="max-width: 100%; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
    
    <br>

    <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="register.php" class="btn" style="padding: 15px 30px; font-size: 1.2rem;">Get Started</a>
        <a href="login.php" class="btn btn-secondary" style="padding: 15px 30px; font-size: 1.2rem;">Login</a>
    <?php else: ?>
        <?php if ($_SESSION['role'] === 'adopter'): ?>
            <a href="adopter/browse_pets.php" class="btn" style="padding: 15px 30px; font-size: 1.2rem;">Browse Pets</a>
        <?php else: ?>
             <a href="logout.php" class="btn" style="padding: 15px 30px; font-size: 1.2rem;">Go to Dashboard</a>
        <?php endif; ?>
    <?php endif; ?>
</div>

<div class="card-grid" style="margin-top: 50px;">
    <div class="stat-card">
        <h3>500+</h3>
        <p>Pets Adopted</p>
    </div>
    <div class="stat-card">
        <h3>200+</h3>
        <p>Active Volunteers</p>
    </div>
    <div class="stat-card">
        <h3>100%</h3>
        <p>Love Guaranteed</p>
    </div>
</div>

<?php include 'footer.php'; ?>
