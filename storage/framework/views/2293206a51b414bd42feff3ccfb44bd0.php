<style>
    @import url('https://fonts.googleapis.com/css2?family=Manrope:wght@500;700;800&family=Space+Grotesk:wght@600;700&display=swap');

    :root {
        --org-bg: #f4f8f6;
        --org-ink: #17312a;
        --org-muted: #60746d;
        --org-accent: #0f7a5b;
        --org-accent-soft: #e0f2eb;
        --org-line: #9fcbbd;
        --org-card: #ffffff;
        --org-shadow: 0 16px 32px rgba(19, 58, 46, 0.12);
    }

    .org-wrap {
        background:
            radial-gradient(circle at 20% -10%, rgba(74, 180, 141, 0.18), transparent 55%),
            radial-gradient(circle at 90% 0%, rgba(177, 220, 204, 0.4), transparent 48%),
            var(--org-bg);
        padding: 34px 0 80px;
    }

    .org-shell {
        max-width: 1220px;
        margin: 0 auto;
        padding: 0 18px;
    }

    .org-intro {
        text-align: center;
        margin-bottom: 34px;
    }

    .org-intro h1 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: clamp(2rem, 4vw, 3.1rem);
        color: var(--org-ink);
        margin: 0;
        letter-spacing: -0.03em;
    }

    .org-intro p {
        margin: 12px auto 0;
        max-width: 760px;
        color: var(--org-muted);
        font-family: 'Manrope', sans-serif;
        font-size: 1.05rem;
    }

    .org-tree {
        position: relative;
        margin-top: 22px;
    }

    .org-tree::before {
        content: '';
        position: absolute;
        top: 118px;
        left: 50%;
        width: 2px;
        height: 42px;
        background: var(--org-line);
        transform: translateX(-50%);
    }

    .org-card {
        background: var(--org-card);
        border-radius: 16px;
        box-shadow: var(--org-shadow);
        border: 1px solid rgba(159, 203, 189, 0.45);
        padding: 16px 18px;
    }

    .org-title {
        font-family: 'Space Grotesk', sans-serif;
        color: var(--org-ink);
        font-size: 1.15rem;
        margin: 0;
    }

    .org-role {
        font-family: 'Manrope', sans-serif;
        color: var(--org-accent);
        margin-top: 4px;
        font-size: 0.94rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .org-person {
        font-family: 'Manrope', sans-serif;
        color: var(--org-muted);
        margin-top: 10px;
        font-size: 0.95rem;
        line-height: 1.35;
    }

    .org-top {
        max-width: 520px;
        margin: 0 auto;
        text-align: center;
        position: relative;
        animation: riseIn 0.55s ease;
    }

    .org-middle {
        display: grid;
        grid-template-columns: repeat(5, minmax(180px, 1fr));
        gap: 16px;
        margin-top: 62px;
        position: relative;
    }

    .org-middle::before {
        content: '';
        position: absolute;
        top: -20px;
        left: 9%;
        right: 9%;
        height: 2px;
        background: var(--org-line);
    }

    .org-middle .org-card {
        text-align: center;
        animation: riseIn 0.6s ease both;
    }

    .org-middle .org-card:nth-child(2) {
        animation-delay: 0.08s;
    }

    .org-middle .org-card:nth-child(3) {
        animation-delay: 0.16s;
    }

    .org-middle .org-card:nth-child(4) {
        animation-delay: 0.24s;
    }

    .org-middle .org-card:nth-child(5) {
        animation-delay: 0.32s;
    }

    .org-middle .org-card::before {
        content: '';
        position: absolute;
        width: 2px;
        height: 20px;
        background: var(--org-line);
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
    }

    .org-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(280px, 1fr));
        gap: 18px;
        margin-top: 26px;
    }

    .org-dept {
        border-radius: 18px;
        background: linear-gradient(180deg, #ffffff 0%, #f7fbf9 100%);
        border: 1px solid rgba(159, 203, 189, 0.45);
        box-shadow: 0 12px 24px rgba(15, 72, 54, 0.08);
        padding: 16px;
        animation: riseIn 0.6s ease both;
    }

    .org-dept:nth-child(2) {
        animation-delay: 0.1s;
    }

    .org-dept:nth-child(3) {
        animation-delay: 0.2s;
    }

    .org-dept:nth-child(4) {
        animation-delay: 0.3s;
    }

    .org-dept:nth-child(5) {
        animation-delay: 0.4s;
    }

    .org-dept h3 {
        margin: 0;
        padding: 10px 12px;
        border-radius: 12px;
        background: var(--org-accent-soft);
        color: var(--org-ink);
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1rem;
        letter-spacing: 0.01em;
    }

    .org-list {
        margin: 12px 0 0;
        padding: 0;
        list-style: none;
        display: grid;
        gap: 10px;
    }

    .org-list li {
        background: #fff;
        border: 1px solid #d7e7e1;
        border-radius: 12px;
        padding: 10px 12px;
    }

    .org-list strong {
        display: block;
        font-family: 'Manrope', sans-serif;
        color: var(--org-ink);
        font-size: 0.92rem;
    }

    .org-list span {
        display: block;
        font-family: 'Manrope', sans-serif;
        color: var(--org-muted);
        font-size: 0.84rem;
        margin-top: 3px;
    }

    .org-note {
        margin-top: 20px;
        color: #4d625c;
        font-family: 'Manrope', sans-serif;
        text-align: center;
        font-size: 0.92rem;
    }

    @keyframes riseIn {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 1200px) {
        .org-middle {
            grid-template-columns: repeat(3, minmax(200px, 1fr));
            margin-top: 56px;
        }

        .org-middle::before {
            left: 16%;
            right: 16%;
        }

        .org-grid {
            grid-template-columns: repeat(2, minmax(260px, 1fr));
        }
    }

    @media (max-width: 767px) {
        .org-wrap {
            padding: 24px 0 56px;
        }

        .org-tree::before,
        .org-middle::before,
        .org-middle .org-card::before {
            display: none;
        }

        .org-middle {
            grid-template-columns: 1fr;
            margin-top: 22px;
        }

        .org-grid {
            grid-template-columns: 1fr;
            margin-top: 16px;
        }

        .org-card,
        .org-dept {
            border-radius: 14px;
        }
    }

    .landing-chatbot {
        position: fixed;
        right: 0;
        bottom: 24px;
        z-index: 9999;
        font-family: 'Manrope', sans-serif;
    }

    .landing-chatbot-toggle {
        width: 58px;
        height: 58px;
        border: 0;
        border-radius: 50%;
        background: linear-gradient(135deg, #0f7a5b, #0b5b44);
        color: #fff;
        font-size: 24px;
        box-shadow: 0 12px 24px rgba(15, 72, 54, 0.28);
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .landing-chatbot-toggle:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 28px rgba(15, 72, 54, 0.32);
    }

    .landing-chatbot-panel {
        position: absolute;
        right: 72px;
        bottom: 0;
        width: min(360px, calc(100vw - 24px));
        background: #fff;
        border-radius: 16px;
        border: 1px solid rgba(159, 203, 189, 0.5);
        box-shadow: 0 20px 38px rgba(10, 43, 33, 0.22);
        overflow: hidden;
        margin-bottom: 0;
        opacity: 0;
        transform: translateY(10px);
        pointer-events: none;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .landing-chatbot.is-open .landing-chatbot-panel {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }

    .landing-chatbot-head {
        padding: 12px 14px;
        background: #0f7a5b;
        color: #fff;
    }

    .landing-chatbot-head strong {
        display: block;
        font-size: 0.98rem;
        letter-spacing: 0.01em;
    }

    .landing-chatbot-head span {
        display: block;
        opacity: 0.9;
        font-size: 0.82rem;
        margin-top: 3px;
    }

    .landing-chatbot-messages {
        height: 300px;
        overflow-y: auto;
        background: #f4f8f6;
        padding: 12px;
        display: grid;
        gap: 10px;
    }

    .landing-chatbot-msg {
        max-width: 88%;
        padding: 9px 11px;
        border-radius: 10px;
        line-height: 1.35;
        font-size: 0.9rem;
    }

    .landing-chatbot-msg.bot {
        background: #e1f3ec;
        color: #16322a;
        border-top-left-radius: 4px;
    }

    .landing-chatbot-msg.user {
        margin-left: auto;
        background: #0f7a5b;
        color: #fff;
        border-top-right-radius: 4px;
    }

    .landing-chatbot-form {
        padding: 10px;
        background: #fff;
        border-top: 1px solid #d6e7e1;
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 8px;
    }

    .landing-chatbot-input {
        border: 1px solid #bfd8cf;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 0.9rem;
        color: #17312a;
        outline: none;
    }

    .landing-chatbot-input:focus {
        border-color: #0f7a5b;
        box-shadow: 0 0 0 3px rgba(15, 122, 91, 0.15);
    }

    .landing-chatbot-send {
        border: 0;
        border-radius: 10px;
        background: #0f7a5b;
        color: #fff;
        padding: 0 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .landing-chatbot-hints {
        padding: 0 12px 12px;
        background: #fff;
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .landing-chatbot-hint {
        border: 1px solid #cbe1d9;
        background: #fff;
        color: #23473b;
        border-radius: 999px;
        padding: 5px 9px;
        font-size: 0.76rem;
        cursor: pointer;
    }

    @media (max-width: 767px) {
        .landing-chatbot {
            right: 0;
            bottom: 12px;
        }

        .landing-chatbot-panel {
            right: 64px;
            width: min(300px, calc(100vw - 84px));
        }
    }
</style>

<?php
    $leaders = [
        ['unit' => 'Chief of Clinics', 'person' => 'Raymond Norman G. Casipit, MD'],
        ['unit' => 'Nursing Service', 'person' => 'Jordan N. Vince Cruz, RN'],
        ['unit' => 'Pharmacy / Central Supply', 'person' => 'Irene M. Gabriel, RPh'],
        ['unit' => 'Finance / Accounting', 'person' => 'Marilou C. Escaño'],
        ['unit' => 'Ancillary Services', 'person' => 'Rowena Theresa C. Ocampo'],
    ];

    $departments = [
        [
            'title' => 'Medical Team',
            'members' => [
                ['name' => 'Joselito V. Casipit, MD', 'role' => 'Family Medicine'],
                ['name' => 'Geraldine A. Casipit, MD', 'role' => 'Pediatrics'],
                ['name' => 'Juancho Mamaraldo, MD', 'role' => 'Orthopedics'],
                ['name' => 'Mahdelyn T. Fernandez, MD', 'role' => 'Radiology'],
                ['name' => 'Sheldon Steven Aquino, MD', 'role' => 'Pathology'],
            ],
        ],
        [
            'title' => 'Nursing Team',
            'members' => [
                ['name' => 'Eunice D. Quinones, RN', 'role' => 'Head Nurse'],
                ['name' => 'Laurie F. Dischoso, RN', 'role' => 'Staff Nurse I'],
                ['name' => 'Mary Stefannie T. Delgado, RN', 'role' => 'Staff Nurse I'],
                ['name' => 'Jeanette D. Dela Pena, RN', 'role' => 'Staff Nurse I'],
                ['name' => 'Annabelle Olivia Pedro', 'role' => 'Staff Nurse II'],
            ],
        ],
        [
            'title' => 'Pharmacy & Supply',
            'members' => [
                ['name' => 'Rachel Ynah G. Casipit', 'role' => 'Head Central Supply'],
                ['name' => 'Mary R. De Capada', 'role' => 'Supply Staff'],
                ['name' => 'M.A. Teodoro Julian', 'role' => 'Supply Staff'],
                ['name' => 'Harlyn Ladicho', 'role' => 'Supply Staff'],
            ],
        ],
        [
            'title' => 'Finance & Admin',
            'members' => [
                ['name' => 'M.A. Teresa Cacapit', 'role' => 'Bookkeeper'],
                ['name' => 'Gloria Bravo', 'role' => 'PhilHealth Officer'],
                ['name' => 'Miriam M. Quero', 'role' => 'Finance Staff'],
                ['name' => 'Norma G. Casipit', 'role' => 'General Services Head'],
            ],
        ],
        [
            'title' => 'Laboratory & Imaging',
            'members' => [
                ['name' => 'Robin Paul C. Ignacio, RRT', 'role' => 'Radiologic Technologist'],
                ['name' => 'Kristel Ariane N. Sison, RMT', 'role' => 'Medical Technologist'],
                ['name' => 'Elsa B. Ramos, RMT', 'role' => 'Medical Technologist'],
                ['name' => 'Helen Grace Asilo, RMT', 'role' => 'Medical Technologist'],
            ],
        ],
        [
            'title' => 'Support Services',
            'members' => [
                ['name' => 'Roberto Abarra', 'role' => 'Housekeeping'],
                ['name' => 'Donald S. Ramos', 'role' => 'Housekeeping'],
                ['name' => 'Mark Zuniga', 'role' => 'Housekeeping'],
                ['name' => 'Ronnie O. Castro', 'role' => 'Driver'],
                ['name' => 'Priscilla Soriano', 'role' => 'Linen & Laundry'],
            ],
        ],
    ];
?>

<section class="org-wrap">
    <div class="org-shell">
        <div class="org-intro wow fadeInUp" data-wow-delay="0.2s">
            <h1>Organizational Chart</h1>
            <p>
                A modern view of leadership and department structure for Sto. Nino De Casipit Infirmary.
                You can directly update names and roles in this page whenever your team changes.
            </p>
        </div>

        <div class="org-tree">
            <div class="org-card org-top">
                <h2 class="org-title">Sto. Nino De Casipit Infirmary</h2>
                <div class="org-role">Executive Leadership</div>
                <div class="org-person">Medical Director: Joselito V. Casipit, MD</div>
                <div class="org-person">Hospital Administrator: Geraldine A. Casipit, MD</div>
            </div>

            <div class="org-middle">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $leaders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leader): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="org-card" style="position: relative;">
                        <h3 class="org-title" style="font-size: 1rem;"><?php echo e($leader['unit']); ?></h3>
                        <div class="org-person" style="margin-top: 8px;"><?php echo e($leader['person']); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="org-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="org-dept">
                        <h3><?php echo e($department['title']); ?></h3>
                        <ul class="org-list">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $department['members']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <strong><?php echo e($member['name']); ?></strong>
                                    <span><?php echo e($member['role']); ?></span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </ul>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <p class="org-note">
            Tip: For annual updates, edit the arrays at the top of this component and keep the layout automatically in sync.
        </p>
    </div>
</section>

<div class="landing-chatbot" id="landing-chatbot">
    <div class="landing-chatbot-panel" aria-live="polite">
        <div class="landing-chatbot-head">
            <strong>SDCG Assistant</strong>
            <span>Ask about departments, schedule, and contact details.</span>
        </div>
        <div class="landing-chatbot-messages" id="landing-chatbot-messages">
            <div class="landing-chatbot-msg bot">
                Hello! I am your SDCG landing page assistant. How can I help you today?
            </div>
        </div>
        <div class="landing-chatbot-hints">
            <button type="button" class="landing-chatbot-hint" data-hint="What are your visiting hours?">Visiting hours</button>
            <button type="button" class="landing-chatbot-hint" data-hint="How do I contact the hospital?">Contact info</button>
            <button type="button" class="landing-chatbot-hint" data-hint="Which departments do you have?">Departments</button>
        </div>
        <form class="landing-chatbot-form" id="landing-chatbot-form">
            <label for="landing-chatbot-input" class="sr-only" style="position:absolute;left:-9999px;">Chat message</label>
            <input
                type="text"
                id="landing-chatbot-input"
                class="landing-chatbot-input"
                placeholder="Type your message..."
                autocomplete="off"
            >
            <button type="submit" class="landing-chatbot-send">Send</button>
        </form>
    </div>
    <button type="button" class="landing-chatbot-toggle" id="landing-chatbot-toggle" aria-label="Open chat assistant">
        <span id="landing-chatbot-toggle-icon">💬</span>
    </button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var root = document.getElementById('landing-chatbot');
        if (!root) {
            return;
        }

        var toggle = document.getElementById('landing-chatbot-toggle');
        var toggleIcon = document.getElementById('landing-chatbot-toggle-icon');
        var form = document.getElementById('landing-chatbot-form');
        var input = document.getElementById('landing-chatbot-input');
        var messages = document.getElementById('landing-chatbot-messages');
        var hints = root.querySelectorAll('.landing-chatbot-hint');

        function appendMessage(role, text) {
            var node = document.createElement('div');
            node.className = 'landing-chatbot-msg ' + role;
            node.textContent = text;
            messages.appendChild(node);
            messages.scrollTop = messages.scrollHeight;
        }

        function buildReply(userText) {
            var q = userText.toLowerCase();

            if (q.includes('hour') || q.includes('open') || q.includes('schedule')) {
                return 'Our regular schedule is Monday to Saturday, 8:00 AM to 5:00 PM. For urgent care, please call the hotline listed in our contact page.';
            }

            if (q.includes('contact') || q.includes('phone') || q.includes('email')) {
                return 'You can reach us through our front desk and official contact channels. Please check the website footer or contact section for the latest numbers.';
            }

            if (q.includes('department') || q.includes('service') || q.includes('doctor')) {
                return 'We have Medical, Nursing, Pharmacy and Supply, Finance and Admin, Laboratory and Imaging, and Support Services departments shown on this page.';
            }

            if (q.includes('appointment') || q.includes('book')) {
                return 'For appointments, please use the appointment feature on the website or contact the front desk for assistance.';
            }

            return 'Thanks for your message. I can help with visiting hours, departments, contact info, and appointment guidance.';
        }

        toggle.addEventListener('click', function () {
            var open = root.classList.toggle('is-open');
            toggleIcon.textContent = open ? '✕' : '💬';
            toggle.setAttribute('aria-label', open ? 'Close chat assistant' : 'Open chat assistant');
            if (open) {
                input.focus();
            }
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            var text = input.value.trim();
            if (!text) {
                return;
            }

            appendMessage('user', text);
            input.value = '';

            window.setTimeout(function () {
                appendMessage('bot', buildReply(text));
            }, 250);
        });

        hints.forEach(function (hint) {
            hint.addEventListener('click', function () {
                input.value = hint.getAttribute('data-hint') || '';
                form.dispatchEvent(new Event('submit', { cancelable: true }));
            });
        });
    });
</script>
<?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views/frontend/home/components/staff-org-chart.blade.php ENDPATH**/ ?>