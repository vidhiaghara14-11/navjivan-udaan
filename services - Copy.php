
<?php
include("includes/header.php");
?>

<style>
.services-page,
.services-page * {
    box-sizing: border-box;
}

.services-page {
    width: 100%;
    padding: 55px 5%;
    background: #f4f8f8;
}

.services-heading {
    text-align: center;
    margin: 0 auto 50px;
    max-width: 900px;
}

.services-heading h1 {
    color: #073b4c;
    font-size: 36px;
    margin-bottom: 15px;
}

.services-heading p {
    color: #647985;
    font-size: 17px;
    line-height: 1.7;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 28px;
    max-width: 1250px;
    margin: auto;
}

.service-card {
    background: #ffffff;
    padding: 30px;
    border-radius: 16px;
    border: 1px solid #e1ebeb;
    box-shadow: 0 5px 18px rgba(0, 50, 60, 0.07);
    transition: 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    min-width: 0;
}

.service-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 28px rgba(0, 50, 60, 0.13);
}

.service-icon {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: #ddf3ef;
    color: #078477;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    flex-shrink: 0;
}

.service-icon svg {
    width: 34px;
    height: 34px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.service-card h2 {
    color: #073b4c;
    font-size: 21px;
    margin: 0 0 14px;
}

.service-card p {
    color: #647985;
    font-size: 15px;
    line-height: 1.8;
    margin: 0;
}

.service-btn {
    display: inline-block;
    margin-top: 22px;
    padding: 12px 23px;
    background: #f59e0b;
    color: #ffffff !important;
    text-decoration: none;
    border-radius: 7px;
    font-weight: bold;
    transition: 0.3s;
}

.service-btn:hover {
    background: #d97706;
    transform: translateY(-2px);
}

.services-summary {
    max-width: 1250px;
    margin: 60px auto 0;
    background: #ffffff;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 5px 18px rgba(0, 50, 60, 0.07);
}

.services-summary h2 {
    text-align: center;
    color: #073b4c;
    margin-bottom: 25px;
}

.services-summary table {
    width: 100%;
    border-collapse: collapse;
}

.services-summary th,
.services-summary td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #e5eeee;
}

.services-summary th {
    background: #073b4c;
    color: #ffffff;
}

.services-summary tr:hover {
    background: #f1f8f8;
}

@media (max-width: 900px) {
    .services-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .services-page {
        padding: 35px 5%;
    }

    .services-grid {
        grid-template-columns: 1fr;
    }

    .services-heading h1 {
        font-size: 29px;
    }

    .services-summary {
        padding: 15px;
        overflow-x: auto;
    }

    .services-summary table {
        min-width: 500px;
    }
}
</style>

<div class="services-page">

    <div class="services-heading">
        <h1>Our Services</h1>

        <p>
            Navjivan Udaan is committed to serving society through various
            welfare activities. Our NGO provides the following services.
        </p>
    </div>

    <div class="services-grid">

        <!-- 01 BLOOD DONATION -->
        <div class="service-card">

            <div class="service-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 2.5C12 2.5 5 11 5 15.5a7 7 0 0 0 14 0C19 11 12 2.5 12 2.5Z"/>
                    <path d="M9 16a3 3 0 0 0 3 3"/>
                </svg>
            </div>

            <h2>Blood Donation Service</h2>

            <p>
                We connect voluntary blood donors with hospitals and patients
                who urgently need blood. Our goal is to ensure that no life is
                lost due to the shortage of blood.
            </p>

            <a href="blood_donor.php" class="service-btn">
                Donate Blood
            </a>

        </div>

        <!-- 02 BLOOD REQUEST -->
        <div class="service-card">

            <div class="service-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M3 21V5h12v16"/>
                    <path d="M15 10h6v11h-6"/>
                    <path d="M7 9h2M7 13h2M7 17h2M11 9h1M11 13h1"/>
                    <path d="M17 14h2M18 13v4M16 15h4"/>
                </svg>
            </div>

            <h2>Blood Request Service</h2>

            <p>
                Patients or their family members can submit blood requests
                through our website. We help them find suitable blood donors
                as quickly as possible.
            </p>

            <a href="blood_request.php" class="service-btn">
                Request Blood
            </a>

        </div>

        <!-- 03 HEALTH CAMP -->
        <div class="service-card">

            <div class="service-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 21s-9-5.5-9-12a5 5 0 0 1 9-3 5 5 0 0 1 9 3c0 6.5-9 12-9 12Z"/>
                    <path d="M12 8v7M8.5 11.5h7"/>
                </svg>
            </div>

            <h2>Health Camp</h2>

            <p>
                We organize free medical check-up camps, health awareness
                programs, vaccination drives, and health education for
                underprivileged communities.
            </p>

        </div>

        <!-- 04 FOOD DISTRIBUTION -->
        <div class="service-card">

            <div class="service-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M4 3v7a3 3 0 0 0 6 0V3"/>
                    <path d="M7 3v18M18 3v18"/>
                    <path d="M18 3c-3 2-3 7 0 9"/>
                </svg>
            </div>

            <h2>Food Distribution</h2>

            <p>
                Our volunteers distribute food and essential supplies to
                poor families, homeless people, and residents of slum areas.
            </p>

        </div>

        <!-- 05 EDUCATION SUPPORT -->
        <div class="service-card">

            <div class="service-icon">
                <svg viewBox="0 0 24 24">
                    <path d="m2 9 10-5 10 5-10 5L2 9Z"/>
                    <path d="M6 11v5c4 3 8 3 12 0v-5"/>
                    <path d="M22 9v7"/>
                </svg>
            </div>

            <h2>Education Support</h2>

            <p>
                We provide educational materials, books, school kits,
                and guidance to children from economically weaker families.
            </p>

        </div>

        <!-- 06 WOMEN EMPOWERMENT -->
        <div class="service-card">

            <div class="service-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="7" r="4"/>
                    <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                    <path d="M9 14h6"/>
                </svg>
            </div>

            <h2>Women Empowerment</h2>

            <p>
                We organize awareness programs, vocational training,
                and skill development activities to help women become
                financially independent.
            </p>

        </div>

        <!-- 07 VOLUNTEER PROGRAM -->
        <div class="service-card">

            <div class="service-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="10" cy="7" r="4"/>
                    <path d="M20 8v6M17 11h6"/>
                </svg>
            </div>

            <h2>Volunteer Program</h2>

            <p>
                Anyone interested in social service can join our NGO as a
                volunteer and participate in blood donation camps, health
                camps, educational activities, and community welfare programs.
            </p>

        </div>

        <!-- 08 MONEY DONATION -->
        <div class="service-card">

            <div class="service-icon">
                <svg viewBox="0 0 24 24">
                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M6 9h.01M18 15h.01"/>
                </svg>
            </div>

            <h2>Money Donation</h2>

            <p>
                Support Navjivan Udaan through monetary donations.
                Your contribution helps us organize camps and other
                community welfare activities.
            </p>

            <a href="donate.php" class="service-btn">
                Donate Now
            </a>

        </div>

        <!-- 09 COMMUNITY WELFARE -->
        <div class="service-card">

            <div class="service-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="3"/>
                    <circle cx="5" cy="10" r="2"/>
                    <circle cx="19" cy="10" r="2"/>
                    <path d="M6 21v-2a6 6 0 0 1 12 0v2"/>
                    <path d="M1 20v-2a4 4 0 0 1 4-4M23 20v-2a4 4 0 0 0-4-4"/>
                </svg>
            </div>

            <h2>Community Welfare</h2>

            <p>
                We work with local communities to support needy people
                and create awareness about social welfare activities.
            </p>

        </div>

    </div>

    <!-- SERVICES SUMMARY -->
    <div class="services-summary">

        <h2>Our Services Summary</h2>

        <table>
            <tr>
                <th>Service</th>
                <th>Description</th>
            </tr>

            <tr>
                <td>Blood Donation</td>
                <td>Providing blood donors for emergency patients.</td>
            </tr>

            <tr>
                <td>Blood Request</td>
                <td>Helping patients receive blood on time.</td>
            </tr>

            <tr>
                <td>Health Camp</td>
                <td>Free medical camps and awareness programs.</td>
            </tr>

            <tr>
                <td>Food Distribution</td>
                <td>Providing food to needy families.</td>
            </tr>

            <tr>
                <td>Education Support</td>
                <td>Helping children continue their education.</td>
            </tr>

            <tr>
                <td>Women Empowerment</td>
                <td>Skill development and awareness programs.</td>
            </tr>

            <tr>
                <td>Volunteer Program</td>
                <td>Register and participate in NGO activities.</td>
            </tr>

            <tr>
                <td>Money Donation</td>
                <td>Supporting social welfare activities through donations.</td>
            </tr>

            <tr>
                <td>Community Welfare</td>
                <td>Supporting local communities and needy people.</td>
            </tr>
        </table>

    </div>

</div>

<?php
include("includes/footer.php");
?>
