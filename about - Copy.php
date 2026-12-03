

<?php
include("includes/header.php");
?>

<style>
.about-table-section {
    width: 90%;
    max-width: 1250px;
    margin: 50px auto;
    font-family: Arial, sans-serif;
}

.about-table-section h1 {
    text-align: center;
    color: #063b59;
    font-size: 32px;
    margin-bottom: 30px;
}

.about-table {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
}

.about-table th {
    background: #075078;
    color: #ffffff;
    padding: 16px;
    border: 1px solid #333;
    text-align: center;
    font-size: 17px;
}

.about-table td {
    padding: 18px;
    border: 1px solid #777;
    color: #444;
    font-size: 16px;
    line-height: 1.7;
    vertical-align: top;
}

.about-table td:first-child {
    text-align: center;
    font-weight: bold;
    width: 10%;
}

.about-table td:nth-child(2) {
    width: 25%;
    font-weight: bold;
    color: #063b59;
}

.about-table tr:nth-child(even) {
    background: #f0f5f7;
}

.about-table tr:hover {
    background: #e3eff4;
}

.about-table ul {
    margin: 0;
    padding-left: 20px;
}

@media(max-width: 700px) {
    .about-table-section {
        width: 96%;
        overflow-x: auto;
    }

    .about-table {
        min-width: 750px;
    }
}
</style>

<div class="about-table-section">

    <h1>About Navjivan Udaan</h1>

    <table class="about-table">

        <thead>
            <tr>
                <th>Sr. No.</th>
                <th>Title</th>
                <th>Description</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td>1</td>
                <td>About Navjivan Udaan</td>
                <td>
                    Navjivan Udaan is a non-governmental organization (NGO)
                    dedicated to improving the lives of underprivileged people.
                    We believe that every individual deserves access to healthcare,
                    education, food, and emergency blood support. Our organization
                    works closely with volunteers, hospitals, and local communities
                    to provide timely assistance and create a positive social impact.
                </td>
            </tr>

            <tr>
                <td>2</td>
                <td>Our History</td>
                <td>
                    Navjivan Udaan was established with the vision of helping people
                    living in slum areas and economically weaker communities.
                    Since its beginning, the organization has organized blood
                    donation drives, health camps, educational support programs,
                    and food distribution activities for people in need.
                </td>
            </tr>

            <tr>
                <td>3</td>
                <td>Our Mission</td>
                <td>
                    Our mission is to save lives through voluntary blood donation,
                    improve public health, support education, and empower people
                    by providing essential social services without discrimination.
                </td>
            </tr>

            <tr>
                <td>4</td>
                <td>Our Vision</td>
                <td>
                    Our vision is to build a society where every person has equal
                    opportunities for healthcare, education, and a better quality
                    of life regardless of their financial background.
                </td>
            </tr>

            <tr>
                <td>5</td>
                <td>Our Objectives</td>
                <td>
                    <ul>
                        <li><b>Blood Donation:</b> Provide emergency blood to patients through voluntary donors.</li>
                        <li><b>Health Camps:</b> Conduct free medical check-ups and awareness programs.</li>
                        <li><b>Education:</b> Support children from slum areas with educational resources.</li>
                        <li><b>Food Distribution:</b> Provide meals to needy families and homeless people.</li>
                        <li><b>Women Empowerment:</b> Encourage women through skill development and awareness activities.</li>
                    </ul>
                </td>
            </tr>

            <tr>
                <td>6</td>
                <td>Our Team</td>
                <td>
                    <ul>
                        <li><b>Rohan Patel:</b> Founder</li>
                        <li><b>Priya Shah:</b> Program Manager</li>
                        <li><b>Amit Kumar:</b> Blood Donation Coordinator</li>
                        <li><b>Neha Joshi:</b> Volunteer Coordinator</li>
                    </ul>
                </td>
            </tr>

            <tr>
                <td>7</td>
                <td>Future Goals</td>
                <td>
                    <ul>
                        <li>Increase blood donor registrations across Gujarat.</li>
                        <li>Organize monthly blood donation camps.</li>
                        <li>Provide educational support to more children.</li>
                        <li>Expand healthcare services in rural and slum areas.</li>
                        <li>Develop a stronger volunteer network.</li>
                    </ul>
                </td>
            </tr>

        </tbody>

    </table>

</div>

<?php
include("includes/footer.php");
?>
