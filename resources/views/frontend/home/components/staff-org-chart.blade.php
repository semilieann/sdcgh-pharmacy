<style>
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
        font-size: clamp(2rem, 4vw, 3.1rem);
        color: var(--org-ink);
        margin: 0;
        letter-spacing: -0.03em;
    }

    .org-intro p {
        margin: 12px auto 0;
        max-width: 760px;
        color: var(--org-muted);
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
        color: var(--org-ink);
        font-size: 1.15rem;
        margin: 0;
    }

    .org-role {
        color: var(--org-accent);
        margin-top: 4px;
        font-size: 0.94rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .org-person {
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
        color: var(--org-ink);
        font-size: 0.92rem;
    }

    .org-list span {
        display: block;
        color: var(--org-muted);
        font-size: 0.84rem;
        margin-top: 3px;
    }

    .org-note {
        margin-top: 20px;
        color: #4d625c;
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
</style>

@php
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
@endphp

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
                @foreach ($leaders as $leader)
                    <div class="org-card" style="position: relative;">
                        <h3 class="org-title" style="font-size: 1rem;">{{ $leader['unit'] }}</h3>
                        <div class="org-person" style="margin-top: 8px;">{{ $leader['person'] }}</div>
                    </div>
                @endforeach
            </div>

            <div class="org-grid">
                @foreach ($departments as $department)
                    <article class="org-dept">
                        <h3>{{ $department['title'] }}</h3>
                        <ul class="org-list">
                            @foreach ($department['members'] as $member)
                                <li>
                                    <strong>{{ $member['name'] }}</strong>
                                    <span>{{ $member['role'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>

        <p class="org-note">
            Tip: For annual updates, edit the arrays at the top of this component and keep the layout automatically in sync.
        </p>
    </div>
</section>
