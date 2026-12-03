NAVJIVAN UDAAN - VOLUNTEER PAGE PATCH

IMPORTANT: Your screenshot still shows the OLD volunteer.php code (INSERT uses column `name`). That means the corrected file has not replaced the file currently running in XAMPP.

1. Close the volunteer page.
2. Open File Explorer and go to: C:\xampp\htdocs\navjivan_udaan\
3. Open the volunteer.php file in this ZIP's navjivan_udaan folder.
4. Copy it to C:\xampp\htdocs\navjivan_udaan\ and choose Replace the file.
5. In phpMyAdmin, select the EXACT database configured in navjivan_udaan\includes\db.php. The provided config says navjivan_udaan (underscore, no spaces).
6. Click the volunteers table -> Structure. Check whether a column named message exists.
7. ONLY if message is missing, click SQL and run:
   ALTER TABLE volunteers ADD COLUMN message TEXT;
8. Open http://localhost/navjivan_udaan/volunteer.php and submit a test form.
9. Open Admin -> Volunteers to verify the record.

Do not drop/delete the database or tables. The PHP page inserts into `full_name`, not `name`, matching the supplied schema.
