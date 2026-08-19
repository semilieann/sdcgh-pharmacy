<?php $__env->startSection('title', 'General Settings'); ?>

<?php $__env->startSection('content'); ?>

<div class="row">
    <div class="col-4 col-sm-2">
        <div class="nav flex-column nav-tabs h-100" id="vert-tabs-tab" role="tablist" aria-orientation="vertical">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('website_settings')): ?>
            <a class="nav-link <?php echo e(@$_GET['active-tab'] == 'website-info' ? 'active' : ''); ?>" id="vert-tabs-1"
                data-toggle="pill" href="#tabs-1" role="tab" aria-controls="tabs-1" aria-selected="true">
                <i class="fas fa-desktop"></i>
                &nbsp;Website Info
            </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('contact_settings')): ?>
            <a class="nav-link <?php echo e(@$_GET['active-tab'] == 'contacts' ? 'active' : ''); ?>" id="vert-tabs-2"
                data-toggle="pill" href="#tabs-2" role="tab" aria-controls="tabs-2" aria-selected="false">
                <i class="fas fa-address-book"></i>
                &nbsp;Contacts
            </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('socials_settings')): ?>
            <a class="nav-link <?php echo e(@$_GET['active-tab'] == 'social-links' ? 'active' : ''); ?>" id="vert-tabs-3"
                data-toggle="pill" href="#tabs-3" role="tab" aria-controls="tabs-3" aria-selected="false">
                <i class="fas fa-share-alt"></i>
                &nbsp;Social Links
            </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('style_settings')): ?>
            <a class="nav-link <?php echo e(@$_GET['active-tab'] == 'style-settings' ? 'active' : ''); ?>" id="vert-tabs-4"
                data-toggle="pill" href="#tabs-4" role="tab" aria-controls="tabs-4" aria-selected="false">
                <i class="fas fa-swatchbook"></i>
                &nbsp;Style Settings
            </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('custom_settings')): ?>
            <a class="nav-link <?php echo e(@$_GET['active-tab'] == 'custom-css' ? 'active' : ''); ?>" id="vert-tabs-5"
                data-toggle="pill" href="#tabs-5" role="tab" aria-controls="tabs-5" aria-selected="false">
                <i class="fas fa-code"></i>
                &nbsp;Custom CSS
            </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('notification_settings')): ?>
            <a class="nav-link <?php echo e(@$_GET['active-tab'] == 'notification-settings' ? 'active' : ''); ?>" id="vert-tabs-6"
                data-toggle="pill" href="#tabs-6" role="tab" aria-controls="tabs-6" aria-selected="false">
                <i class="fas fa-envelope"></i>
                &nbsp;Notification Settings
            </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('website_status_settings')): ?>
            <a class="nav-link <?php echo e(@$_GET['active-tab'] == 'website-status' ? 'active' : ''); ?>" id="vert-tabs-7"
                data-toggle="pill" href="#tabs-7" role="tab" aria-controls="tabs-7" aria-selected="false">
                <i class="fas fa-power-off"></i>
                &nbsp;Website Status
            </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('invoice_settings')): ?>
            <a class="nav-link <?php echo e(@$_GET['active-tab'] == 'invoice-settings' ? 'active' : ''); ?>" id="vert-tabs-8"
                data-toggle="pill" href="#tabs-8" role="tab" aria-controls="tabs-8" aria-selected="false">
                <i class="fas fa-file-invoice"></i>
                &nbsp;Invoice Settings
            </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-8 col-sm-10">
        <div class="tab-content" id="vert-tabs-tabContent">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('website_settings')): ?>
            <div class="tab-pane fade <?php echo e(@$_GET['active-tab'] == 'website-info' ? 'active show' : ''); ?>" id="tabs-1"
                role="tabpanel" aria-labelledby="vert-tabs-1">

                <form action="<?php echo e(route('backend.admin.settings.website.info.update')); ?>" method="post" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <div class="col-md-12 d-flex justify-content-between">
                        <h5>
                            <i class="fas fa-desktop"></i>
                            &nbsp;&nbsp;Website Info
                        </h5>
                        <button type="submit" class="btn bg-gradient-primary">
                            <i class="fas fa-reply"></i>
                            &nbsp;Save Changes
                        </button>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Website Title</label>
                            <input class="form-control" name="site_name" type="text"
                                value="<?php echo e(readConfig('site_name')); ?>" placeholder="Enter Site Title">
                        </div>
                        <div class="form-group">
                            <label>Meta Description</label>
                            <textarea class="form-control" rows="2" name="meta_description" cols="50"
                                placeholder="Enter Meta Description"><?php echo e(readConfig('meta_description')); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Meta Keywords</label>
                            <textarea class="form-control" rows="2" name="meta_keywords" cols="50" placeholder="Enter Keywords"><?php echo e(readConfig('meta_keywords')); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Website URL</label>
                            <input class="form-control" name="site_url" type="url"
                                value="<?php echo e(readConfig('site_url')); ?>" placeholder="Enter Site URL">
                        </div>
                        <div class="form-group">
                            <label>Website Logo</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="site_logo" name="site_logo" accept="image/*">
                                    <label class="custom-file-label" for="site_logo">Choose logo...</label>
                                </div>
                            </div>
                            <?php
                                $current_logo = session('new_logo') ?? readConfig('site_logo');
                            ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($current_logo): ?>
                                <div class="mt-3">
                                    <p class="text-sm">Current Logo:</p>
                                    <img src="<?php echo e(assetImage($current_logo)); ?>?v=<?php echo e(time()); ?>" alt="Logo" style="max-width: 150px; max-height: 100px;" class="img-thumbnail">
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </form>

            </div>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('contact_settings')): ?>
            <div class="tab-pane fade <?php echo e(@$_GET['active-tab'] == 'contacts' ? 'active show' : ''); ?>" id="tabs-2"
                role="tabpanel" aria-labelledby="vert-tabs-2">

                <form action="<?php echo e(route('backend.admin.settings.website.contacts.update')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="col-md-12 d-flex justify-content-between">
                        <h5>
                            <i class="fas fa-address-book"></i>
                            &nbsp;&nbsp;Contacts
                        </h5>
                        <button type="submit" class="btn bg-gradient-primary">
                            <i class="fas fa-reply"></i>
                            &nbsp;Save Changes
                        </button>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Address</label>
                            <input placeholder="" class="form-control" name="contact_address" type="text"
                                value="<?php echo e(readConfig('contact_address')); ?>">
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input placeholder="Phone" class="form-control" name="contact_phone" type="tel"
                                value="<?php echo e(readConfig('contact_phone')); ?>">
                        </div>
                        <div class="form-group">
                            <label>Fax</label>
                            <input placeholder="Fax" class="form-control" name="contact_fax" type="tel"
                                value="<?php echo e(readConfig('contact_fax')); ?>">
                        </div>
                        <div class="form-group">
                            <label>Mobile</label>
                            <input placeholder="Mobile" class="form-control" name="contact_mobile" type="tel"
                                value="<?php echo e(readConfig('contact_mobile')); ?>">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input placeholder="Email" class="form-control" name="contact_email" type="email"
                                value="<?php echo e(readConfig('contact_email')); ?>">
                        </div>
                        <div class="form-group">
                            <label>Working Time</label>
                            <input placeholder="Sunday to Thursday 08:00 AM to 05:00 PM" class="form-control"
                                name="working_hour" type="text" value="<?php echo e(readConfig('working_hour')); ?>">
                        </div>
                    </div>
                </form>

            </div>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('socials_settings')): ?>
            <div class="tab-pane fade <?php echo e(@$_GET['active-tab'] == 'social-links' ? 'active show' : ''); ?>"
                id="tabs-3" role="tabpanel" aria-labelledby="vert-tabs-3">
                <form action="<?php echo e(route('backend.admin.settings.website.social.link.update')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="col-md-12 d-flex justify-content-between">
                        <h5>
                            <i class="fas fa-share-alt"></i>
                            &nbsp;&nbsp;Social Links
                        </h5>
                        <button type="submit" class="btn bg-gradient-primary">
                            <i class="fas fa-reply"></i>
                            &nbsp;Save Changes
                        </button>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>
                                <i class="fab fa-facebook"></i>
                                &nbsp; Facebook
                            </label>
                            <input placeholder="Facebook" class="form-control" name="facebook_link" type="url"
                                value="<?php echo e(readConfig('facebook_link')); ?>">
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="fab fa-twitter"></i>
                                &nbsp; Twitter
                            </label>
                            <input placeholder="Twitter" class="form-control" name="twitter_link" type="url"
                                value="<?php echo e(readConfig('twitter_link')); ?>">
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="fab fa-linkedin"></i>
                                &nbsp; Linkedin
                            </label>
                            <input placeholder="Linkedin" class="form-control" name="linkedin_link" type="url"
                                value="<?php echo e(readConfig('linkedin_link')); ?>">
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="fab fa-youtube"></i>
                                &nbsp; Youtube
                            </label>
                            <input placeholder="Youtube" class="form-control" name="youtube_link" type="url"
                                value="<?php echo e(readConfig('youtube_link')); ?>">
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="fab fa-instagram"></i>
                                &nbsp; Instagram
                            </label>
                            <input placeholder="Instagram" class="form-control" name="instagram_link" type="url"
                                value="<?php echo e(readConfig('instagram_link')); ?>">
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="fab fa-pinterest"></i>
                                &nbsp; Pinterest
                            </label>
                            <input placeholder="Pinterest" class="form-control" name="pinterest_link" type="url"
                                value="<?php echo e(readConfig('pinterest_link')); ?>">
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="fab fa-tumblr"></i>
                                &nbsp; Tumblr
                            </label>
                            <input placeholder="Tumblr" class="form-control" name="tumblr_link" type="url"
                                value="<?php echo e(readConfig('tumblr_link')); ?>">
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="fab fa-snapchat"></i>
                                &nbsp; Snapchat
                            </label>
                            <input placeholder="Snapchat" class="form-control" name="snapchat_link" type="url"
                                value="<?php echo e(readConfig('snapchat_link')); ?>">
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="fab fa-facebook-messenger"></i>
                                &nbsp; Facebook Messenger
                            </label>
                            <input placeholder="https://m.me/your_page_username" class="form-control" name="messenger_link" type="url"
                                value="<?php echo e(readConfig('messenger_link')); ?>">
                        </div>
                    </div>
                </form>
            </div>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('style_settings')): ?>
            <div class="tab-pane fade <?php echo e(@$_GET['active-tab'] == 'style-settings' ? 'active show' : ''); ?>"
                id="tabs-4" role="tabpanel" aria-labelledby="vert-tabs-4">

                <form action="<?php echo e(route('backend.admin.settings.website.style.settings.update')); ?>" method="post"
                    enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="col-md-12 d-flex justify-content-between">
                        <h5>
                            <i class="fas fa-swatchbook"></i>
                            &nbsp;&nbsp;Style Settings
                        </h5>
                        <button type="submit" class="btn bg-gradient-primary">
                            <i class="fas fa-reply"></i>
                            &nbsp;Save Changes
                        </button>
                    </div>

                    <div class="col-12 my-2">
                        <label>Site Logo</label>

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="col-sm-12 box p-a-xs text-center">
                                    <img src="<?php echo e(assetImage(readconfig('site_logo'))); ?>"
                                        class="img-fluid thumbnail-preview site-logo-placeholder">
                                </div>
                            </div>
                        </div>
                        <input class="form-control" accept="image/*" name="site_logo" type="file"
                            onchange="previewThumbnail(this)">
                        <small>
                            <i class="far fa-question-circle"></i>
                            ( 260x60 px ) - Extensions: .png, .jpg, .jpeg, .gif, .svg
                        </small>
                    </div>
                    <hr>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="style_fav">Favicon</label>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="col-sm-12 box p-a-xs text-center">
                                        <a target="_blank" href="<?php echo e(assetImage(readconfig('favicon_icon'))); ?>">
                                            <img src="<?php echo e(assetImage(readconfig('favicon_icon'))); ?>"
                                                class="img-fluid thumbnail-preview site-logo-placeholder">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <input class="form-control" accept="image/*" name="favicon_icon" type="file"
                                onchange="previewThumbnail(this)">
                            <small>
                                <i class="far fa-question-circle"></i>
                                ( 32x32 px ) - Extensions: .png, .jpg, .jpeg, .gif, .svg
                            </small>
                        </div>
                        <div class="col-sm-6">
                            <label for="style_apple">Apple Icon</label>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="col-sm-12 box p-a-xs text-center">
                                        <a target="_blank" href="<?php echo e(assetImage(readconfig('favicon_icon_apple'))); ?>">
                                            <img src="<?php echo e(assetImage(readconfig('favicon_icon_apple'))); ?>"
                                                class="img-fluid thumbnail-preview site-logo-placeholder">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <input class="form-control" accept="image/*" name="favicon_icon_apple" type="file"
                                onchange="previewThumbnail(this)">
                            <small>
                                <i class="far fa-question-circle"></i>
                                ( 180x180 px ) - Extensions: .png, .jpg, .jpeg, .gif, .svg
                            </small>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group">
                        <label>Newsletter Subscribe</label>
                        <div class="radio bg-white rounded pt-2 pl-2 border">
                            <label class="ui-check ui-check-md">
                                <input <?php echo e(readConfig('newsletter_subscribe') == 1 ? 'checked' : ''); ?>

                                    name="newsletter_subscribe" type="radio" value="1">
                                <i class="dark-white"></i>
                                Active
                            </label>
                            &nbsp; &nbsp;
                            <label class="ui-check ui-check-md">
                                <input <?php echo e(readConfig('newsletter_subscribe') == 0 ? 'checked' : ''); ?>

                                    name="newsletter_subscribe" type="radio" value="0">
                                <i class="dark-white"></i>
                                Not Active
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('custom_settings')): ?>
            <div class="tab-pane fade <?php echo e(@$_GET['active-tab'] == 'custom-css' ? 'active show' : ''); ?>" id="tabs-5"
                role="tabpanel" aria-labelledby="vert-tabs-5">
                <form action="<?php echo e(route('backend.admin.settings.website.custom.css.update')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="col-md-12 d-flex justify-content-between">
                        <h5>
                            <i class="fas fa-code"></i>
                            &nbsp;&nbsp;Custom CSS
                        </h5>
                        <button type="submit" class="btn bg-gradient-primary">
                            <i class="fas fa-reply"></i>
                            &nbsp;Save Changes
                        </button>
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <textarea placeholder="" class="form-control" rows="17" name="custom_css" cols="50"><?php echo e(readConfig('custom_css')); ?></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('notification_settings')): ?>
            <div class="tab-pane fade <?php echo e(@$_GET['active-tab'] == 'notification-settings' ? 'active show' : ''); ?>"
                id="tabs-6" role="tabpanel" aria-labelledby="vert-tabs-6">
                <form action="<?php echo e(route('backend.admin.settings.website.notification.settings.update')); ?>"
                    method="post">
                    <?php echo csrf_field(); ?>
                    <div class="col-md-12 d-flex justify-content-between">
                        <h5>
                            <i class="fas fa-envelope"></i>
                            &nbsp;&nbsp;Notification Settings
                        </h5>
                        <button type="submit" class="btn bg-gradient-primary">
                            <i class="fas fa-reply"></i>
                            &nbsp;Save Changes
                        </button>
                    </div>
                    <div class="p-a-md col-md-12">
                        <div class="form-group">
                            <label>Website Notification Email</label>
                            <input placeholder="Enter email" class="form-control" name="notify_email_address"
                                type="email" value="<?php echo e(readConfig('notify_email_address')); ?>">
                        </div>
                        <div class="form-group">
                            <label>Send me an email on new contact Messages : </label>
                            <div class="radio bg-white rounded pt-2 pl-2 border">
                                <label class="ui-check ui-check-md">
                                    <input <?php echo e(readConfig('notify_messages_status') == 1 ? 'checked' : ''); ?>

                                        name="notify_messages_status" type="radio" value="1">
                                    <i class="dark-white"></i>
                                    Yes
                                </label>
                                &nbsp; &nbsp;
                                <label class="ui-check ui-check-md">
                                    <input <?php echo e(readConfig('notify_messages_status') == 0 ? 'checked' : ''); ?>

                                        name="notify_messages_status" type="radio" value="0">
                                    <i class="dark-white"></i>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Send me an email on new Comments : </label>
                            <div class="radio bg-white rounded pt-2 pl-2 border">
                                <label class="ui-check ui-check-md">
                                    <input <?php echo e(readConfig('notify_comments_status') == 1 ? 'checked' : ''); ?>

                                        name="notify_comments_status" type="radio" value="1">
                                    <i class="dark-white"></i>
                                    Yes
                                </label>
                                &nbsp; &nbsp;
                                <label class="ui-check ui-check-md">
                                    <input <?php echo e(readConfig('notify_comments_status') == 0 ? 'checked' : ''); ?>

                                        name="notify_comments_status" type="radio" value="0">
                                    <i class="dark-white"></i>
                                    No
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('website_status_settings')): ?>
            <div class="tab-pane fade <?php echo e(@$_GET['active-tab'] == 'website-status' ? 'active show' : ''); ?>"
                id="tabs-7" role="tabpanel" aria-labelledby="vert-tabs-7">
                <form action="<?php echo e(route('backend.admin.settings.website.status.update')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="col-md-12 d-flex justify-content-between">
                        <h5>
                            <i class="fas fa-power-off"></i>
                            &nbsp;&nbsp;Website Status
                        </h5>
                        <button type="submit" class="btn bg-gradient-primary">
                            <i class="fas fa-reply"></i>
                            &nbsp;Save Changes
                        </button>
                    </div>
                    <div class="p-a-md col-md-12">
                        <div class="form-group">
                            <label>Website Status : </label>
                            <div class="radio bg-white rounded pt-2 pl-2 border">
                                <label class="ui-check ui-check-md">
                                    <input <?php echo e(readConfig('is_live') == 1 ? 'checked' : ''); ?> name="is_live"
                                        type="radio" value="1">
                                    <i class="dark-white"></i>
                                    Active
                                </label>
                                &nbsp; &nbsp;
                                <label class="ui-check ui-check-md">
                                    <input <?php echo e(readConfig('is_live') == 0 ? 'checked' : ''); ?> name="is_live"
                                        type="radio" value="0">
                                    <i class="dark-white"></i>
                                    Not Active
                                </label>
                            </div>
                        </div>

                        <div class="form-group <?php echo e(readConfig('is_live') == 1 ? 'd-none' : ''); ?>" id="close_msg_div">
                            <label>Close Message</label>
                            <textarea placeholder="Close Message" class="form-control" rows="4" name="close_msg" cols="50">Website under maintenance&lt;h1&gt;Comming SOON&lt;/h1&gt;</textarea>
                        </div>
                    </div>
                </form>
            </div>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('invoice_settings')): ?>
            <div class="tab-pane fade <?php echo e(@$_GET['active-tab'] == 'invoice-settings' ? 'active show' : ''); ?>"
                id="tabs-8" role="tabpanel" aria-labelledby="vert-tabs-8">
                <form action="<?php echo e(route('backend.admin.settings.website.invoice.update')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="col-md-12 d-flex justify-content-between">
                        <h5>
                            <i class="fas fa-file-invoice"></i>
                            &nbsp;&nbsp;Invoice Settings
                        </h5>
                        <button type="submit" class="btn bg-gradient-primary">
                            <i class="fas fa-reply"></i>
                            &nbsp;Save Changes
                        </button>
                    </div>
                    <div class="form-group">
                        <label>Note to customer</label>
                        <input type="text" class="form-control" placeholder="Enter message for invoice" name="note_to_customer_invoice" value="<?php echo e(readConfig('note_to_customer_invoice')); ?>">
                    </div>
                    <div class="form-group d-flex align-items-center">
                        <label class="switch"><input type="hidden" name="is_show_logo_invoice" value="0">
                            <input onclick="updateCheckboxValue(this)" type="checkbox" <?php echo e(readConfig('is_show_logo_invoice') == 1 ? 'checked' : ''); ?> name="is_show_logo_invoice" id="is_show_logo_invoice" value="<?php echo e(readConfig('is_show_logo_invoice') == 1 ? 1 : '0'); ?>">
                            <span class="slider round"></span>
                        </label>
                        <label for="is_show_logo_invoice" class="mx-2">Logo</label>
                    </div>
                    <div class="form-group d-flex align-items-center">
                        <label class="switch"><input type="hidden" name="is_show_site_invoice" value="0">
                            <input onclick="updateCheckboxValue(this)" type="checkbox" <?php echo e(readConfig('is_show_site_invoice') == 1 ? 'checked' : ''); ?> name="is_show_site_invoice" id="is_show_site_invoice" value="<?php echo e(readConfig('is_show_site_invoice') == 1 ? 1 : '0'); ?>">
                            <span class="slider round"></span>
                        </label>
                        <label for="is_show_site_invoice" class="mx-2">Site Name</label>
                    </div>
                    <div class="form-group d-flex align-items-center">
                        <label class="switch"><input type="hidden" name="is_show_phone_invoice" value="0">
                            <input onclick="updateCheckboxValue(this)" type="checkbox" <?php echo e(readConfig('is_show_phone_invoice') == 1 ? 'checked' : ''); ?> name="is_show_phone_invoice" id="is_show_phone_invoice" value="<?php echo e(readConfig('is_show_phone_invoice') == 1 ? 1 : '0'); ?>">
                            <span class="slider round"></span>
                        </label>

                        <label for="is_show_phone_invoice" class="mx-2">Phone</label>
                    </div>
                    <div class="form-group d-flex align-items-center">
                        <label class="switch"><input type="hidden" name="is_show_email_invoice" value="0">
                            <input onclick="updateCheckboxValue(this)" type="checkbox" <?php echo e(readConfig('is_show_email_invoice') == 1 ? 'checked' : ''); ?> name="is_show_email_invoice" id="is_show_email_invoice" value="<?php echo e(readConfig('is_show_email_invoice') == 1 ? 1 : '0'); ?>">
                            <span class="slider round"></span>
                        </label>
                        <label for="is_show_email_invoice" class="mx-2">Email</label>
                    </div>
                    <div class="form-group d-flex align-items-center">
                        <label class="switch"><input type="hidden" name="is_show_address_invoice" value="0">
                            <input onclick="updateCheckboxValue(this)" type="checkbox" <?php echo e(readConfig('is_show_address_invoice') == 1 ? 'checked' : ''); ?> name="is_show_address_invoice" id="is_show_address_invoice" value="<?php echo e(readConfig('is_show_address_invoice') == 1 ? 1 : '0'); ?>">
                            <span class="slider round"></span>
                        </label>
                        <label for="is_show_address_invoice" class="mx-2">Address</label>
                    </div>
                    <div class="form-group d-flex align-items-center">
                        <label class="switch"><input type="hidden" name="is_show_customer_invoice" value="0">
                            <input onclick="updateCheckboxValue(this)" type="checkbox" <?php echo e(readConfig('is_show_customer_invoice') == 1 ? 'checked' : ''); ?> name="is_show_customer_invoice" id="is_show_customer_invoice" value="<?php echo e(readConfig('is_show_customer_invoice') == 1 ? 1 : '0'); ?>">
                            <span class="slider round"></span>
                        </label>
                        <label for="is_show_customer_invoice" class="mx-2">Customer</label>
                    </div>
                    <div class="form-group d-flex align-items-center">
                        <label class="switch"><input type="hidden" name="is_show_note_invoice" value="0">
                            <input onclick="updateCheckboxValue(this)" type="checkbox" <?php echo e(readConfig('is_show_note_invoice') == 1 ? 'checked' : ''); ?> name="is_show_note_invoice" id="is_show_note_invoice" value="<?php echo e(readConfig('is_show_note_invoice') == 1 ? 1 : '0'); ?>">
                            <span class="slider round"></span>
                        </label>
                        <label for="is_show_note_invoice" class="mx-2">Note to customer</label>
                    </div>
                    <div class="form-group">
                        <label class="">Pos Invoice Width</label>
                        <select name="receiptMaxwidth" class="form-control col-6">
                            <option value="300px" <?php echo e(readConfig('receiptMaxwidth') == '300px' ? 'selected' : ''); ?>>Small</option>
                            <option value="400px" <?php echo e(readConfig('receiptMaxwidth') == '400px' ? 'selected' : ''); ?>>Medium</option>
                            <option value="500px" <?php echo e(readConfig('receiptMaxwidth') == '500px' ? 'selected' : ''); ?>>Large</option>
                        </select>
                    </div>

            </div>
            <?php endif; ?>
            </form>
        </div>
    </div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script>
    $('input[type=radio][name=is_live]').on("change", function() {
        if (this.value == '0') {
            $("#close_msg_div").removeClass('d-none');
        } else {
            $("#close_msg_div").addClass('d-none');
        }
    });

    function updateCheckboxValue(checkbox) {
        checkbox.value = checkbox.checked ? '1' : '0';
    }
    
    // Handle file input label update
    $('#site_logo').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName || 'Choose logo...');
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\settings\website-settings\general.blade.php ENDPATH**/ ?>