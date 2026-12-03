<?php

include("includes/db.php");
include("includes/header.php");

?>

<section class="events-page">

    <div class="events-container">

        <!-- PAGE HEADING -->

        <div class="events-heading">

            <h1>Our Events</h1>

            <p>
                Discover upcoming programs, campaigns, community
                activities and initiatives organized by Navjivan Udaan.
            </p>

        </div>


        <!-- EVENTS BOX -->

        <div class="events-main-box">

            <div class="events-box-header">

                <h2>Upcoming &amp; Recent Events</h2>

                <p>
                    Stay connected with our activities and community initiatives.
                </p>

            </div>


            <div class="events-list">

                <?php

                $eventQuery = mysqli_query(
                    $conn,
                    "SELECT * FROM events ORDER BY event_date DESC"
                );

                if ($eventQuery && mysqli_num_rows($eventQuery) > 0) {

                    while ($event = mysqli_fetch_assoc($eventQuery)) {

                        $title = !empty($event['title'])
                            ? $event['title']
                            : 'Navjivan Udaan Event';

                        $description = !empty($event['description'])
                            ? $event['description']
                            : '';

                        $location = !empty($event['location'])
                            ? $event['location']
                            : '';

                        $date = !empty($event['event_date'])
                            ? $event['event_date']
                            : '';

                        $image = !empty($event['image'])
                            ? $event['image']
                            : '';

                ?>

                        <article class="event-item">

                            <?php if ($image != "") { ?>

                                <div class="event-item-image">

                                    <img
                                        src="/navjivan_udaan/uploads/events/<?php echo htmlspecialchars($image); ?>"
                                        alt="<?php echo htmlspecialchars($title); ?>"
                                    >

                                </div>

                            <?php } else { ?>

                                <div class="event-item-no-image">

                                    <span>Navjivan Udaan</span>

                                </div>

                            <?php } ?>


                            <div class="event-item-content">

                                <div class="event-item-date">

                                    📅

                                    <?php

                                    if ($date != "") {

                                        $timestamp = strtotime($date);

                                        if ($timestamp !== false) {

                                            echo date("d M Y", $timestamp);

                                        } else {

                                            echo htmlspecialchars($date);

                                        }

                                    }

                                    ?>

                                </div>


                                <h3>
                                    <?php echo htmlspecialchars($title); ?>
                                </h3>


                                <?php if ($location != "") { ?>

                                    <div class="event-item-location">

                                        📍
                                        <?php echo htmlspecialchars($location); ?>

                                    </div>

                                <?php } ?>


                                <?php if ($description != "") { ?>

                                    <p>
                                        <?php echo nl2br(htmlspecialchars($description)); ?>
                                    </p>

                                <?php } ?>

                            </div>

                        </article>

                <?php

                    }

                } else {

                ?>

                    <div class="no-events">

                        <div class="no-events-icon">
                            📅
                        </div>

                        <h3>No Events Available</h3>

                        <p>
                            New events will be displayed here.
                        </p>

                    </div>

                <?php

                }

                ?>

            </div>

        </div>

    </div>

</section>


<?php

include("includes/footer.php");

?>