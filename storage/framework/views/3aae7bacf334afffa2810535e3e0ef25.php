<style>
    .merido-topbar {
        background: #fff;
        border-bottom: 1px solid #e8eef5;
        padding: 6px 0;
        font-size: 12px;
        color: #555;
    }
    .merido-topbar .container {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 16px;
    }
    .merido-topbar .topbar-left a {
        color: #444;
        text-decoration: none;
        transition: color 0.2s;
    }
    .merido-topbar .topbar-left a:hover { color: #0f5fb2; }
    .merido-topbar .topbar-left i { margin-right: 5px; color: #0f5fb2; }
    .merido-topbar .topbar-right { display: flex; align-items: center; gap: 10px; }
    .merido-topbar .topbar-right a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border: 1px solid #d6e2f0;
        border-radius: 50%;
        color: #555;
        font-size: 12px;
        text-decoration: none;
        transition: all 0.2s;
    }
    .merido-topbar .topbar-right a:hover {
        background: #0f5fb2;
        border-color: #0f5fb2;
        color: #fff;
    }
</style>

<div class="merido-topbar">
    <div class="container">
        <div class="topbar-left" style="margin-right: auto; display:none;"></div>
        <div class="topbar-left" style="font-size:11.5px;">
            <i class="fa fa-envelope-o"></i><a href="mailto:sdgh.info.admin018@gmail.com" style="font-size:11.5px;">sdgh.info.admin018@gmail.com</a>
        </div>
        <div class="topbar-right">
            <a href="<?php echo e(readConfig('facebook_link') ?? '#'); ?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-facebook"></i></a>
            <a href="<?php echo e(readConfig('twitter_link') ?? '#'); ?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-twitter"></i></a>
            <a href="<?php echo e(readConfig('instagram_link') ?? '#'); ?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-instagram"></i></a>
            <a href="<?php echo e(readConfig('linkedin_link') ?? '#'); ?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-linkedin"></i></a>
            <a href="<?php echo e(readConfig('messenger_link') ?? '#'); ?>" target="_blank" rel="noopener noreferrer" title="Messenger"><i class="fa fa-facebook-messenger"></i></a>
        </div>
    </div>
</div><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views/frontend/home/layouts/header.blade.php ENDPATH**/ ?>