<footer class="footer" style="background: #1a1a1a; color: #e0e0e0; padding: 3rem 1rem; text-align: center; margin-top: 4rem;">
    <div class="container" style="max-width: 800px; margin: 0 auto;">
        <div class="footer-details" style="display: flex; justify-content: center; gap: 3rem; flex-wrap: wrap; margin-bottom: 2rem;">
            <div class="footer-info" style="flex: 1; min-width: 200px;">
                <h5 class="title" style="font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem; color: white;">About Us</h5>
                <p style="font-size: 0.9rem; line-height: 1.5; margin: 0;">Your trusted partner for quality pharmacy services and healthcare solutions.</p>
            </div>
            <div class="footer-info" style="flex: 1; min-width: 200px;">
                <h5 class="title" style="font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem; color: white;">Contact Info</h5>
                <ul class="footerlist" style="list-style: none; padding: 0; margin: 0; font-size: 0.9rem; line-height: 1.8;">
                    <li><strong>Address:</strong> <a href="<?php echo e(readConfig('map_url', '#')); ?>" target="_blank" style="text-decoration: none; color: #4da6ff; cursor: pointer;"><?php echo e(readConfig('contact_address', 'Dhaka, Bangladesh')); ?></a></li>
                    <li><strong>Phone:</strong> <?php echo e(readConfig('contact_phone', '+1 (151) 373-7979')); ?></li>
                    <li><strong>Email:</strong> <?php echo e(readConfig('contact_email', 'qpos@gmail.com')); ?></li>
                    <li><strong>Hours:</strong> <?php echo e(readConfig('working_hour', 'Sun - Thu 10:30am - 07:00pm')); ?></li>
                </ul>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #333;">
            <p id="copyrightyear" style="color: #e0e0e0; font-size: 0.9rem; margin: 0;"></p>
        </div>
    </div>
</footer>
<?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\components\frontend\footer.blade.php ENDPATH**/ ?>