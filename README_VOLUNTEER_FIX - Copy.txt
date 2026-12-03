NAVJIVAN UDAAN - VOLUNTEER FIX

This ZIP contains the original website with only these volunteer-related corrections:
1. volunteer.php now inserts into the existing full_name column using a prepared statement.
2. The SQL schema includes the missing volunteers.message column.
3. admin/volunteers.php has its opening PHP tag corrected.

INSTALL
1. Make a backup of your current C:\xampp\htdocs\navjivan_udaan folder.
2. Extract this ZIP. Copy the contents of its navjivan_udaan folder over your existing navjivan_udaan folder, allowing the corrected files to replace the old ones. Do not rename the folder.
3. Open http://localhost/phpmyadmin
4. In the left database list, select exactly navjivan_udaan (underscore, NO spaces). The PHP config connects to this exact database name.
5. If the volunteers table exists, open the Import tab and import volunteers_database_fix.sql from this ZIP. This safely adds message only if it is missing.
6. Open http://localhost/navjivan_udaan/volunteer.php and submit a test registration.
7. Open Admin Login, then Volunteers. The new record should appear there.

If the navjivan_udaan database itself has no tables, select that exact database and import:
navjivan_udaan/includes/database/navjivan_udaan.sql
Do not import into a database whose name contains a space.

Admin credentials in the supplied SQL seed: username admin, password admin123. If you previously changed the admin password, use your current password.
