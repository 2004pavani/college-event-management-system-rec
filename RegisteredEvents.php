<?php
require_once 'utils/header.php';
require_once 'utils/styles.php';

$usn = $_POST['usn'];

include_once 'classes/db1.php';

// Query to fetch registered events
$registered_result = mysqli_query($conn, "
    SELECT e.event_title, st.st_name, s.name, ef.Date, ef.time, ef.location 
    FROM registered r
    JOIN events e ON r.event_id = e.event_id
    JOIN staff_coordinator s ON r.event_id = s.event_id
    JOIN student_coordinator st ON r.event_id = st.event_id
    JOIN event_info ef ON r.event_id = ef.event_id
    WHERE r.usn = '$usn'
");

// Query to fetch not registered events
$not_registered_result = mysqli_query($conn, "
    SELECT e.event_title, st.st_name, s.name, ef.Date, ef.time, ef.location 
    FROM events e
    JOIN staff_coordinator s ON e.event_id = s.event_id
    JOIN student_coordinator st ON e.event_id = st.event_id
    JOIN event_info ef ON e.event_id = ef.event_id
    WHERE e.event_id NOT IN (SELECT event_id FROM registered WHERE usn = '$usn')
");
?>

<div class="content">
    <div class="container">
        <h1>Registered Events</h1>
        <?php if (mysqli_num_rows($registered_result) > 0) { ?> 
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Student Coordinator</th>
                        <th>Staff Coordinator</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_array($registered_result)) { ?>
                        <tr>
                            <td><?php echo $row['event_title']; ?></td>
                            <td><?php echo $row['st_name']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['Date']; ?></td>
                            <td><?php echo $row['time']; ?></td>
                            <td><?php echo $row['location']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else {
            echo 'Not Yet Registered any events';
        } ?>
    </div>
</div>

<div class="content">
    <div class="container">
        <h1>Not Registered Events</h1>
        <?php if (mysqli_num_rows($not_registered_result) > 0) { ?> 
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Student Coordinator</th>
                        <th>Staff Coordinator</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_array($not_registered_result)) { ?>
                        <tr>
                            <td><?php echo $row['event_title']; ?></td>
                            <td><?php echo $row['st_name']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['Date']; ?></td>
                            <td><?php echo $row['time']; ?></td>
                            <td><?php echo $row['location']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else {
            echo 'No events found that are not registered';
        } ?>
    </div>
</div>

<?php include 'utils/footer.php'; ?>
