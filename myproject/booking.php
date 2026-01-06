<?php
include 'db.php';

// Fetch destinations for dropdown
$result = $conn->query("SELECT * FROM Destination");
?>

<form action="booking_process.php" method="post">
    <!-- Destination Dropdown -->
    <label for="destination">Destination</label>
    <select id="destination" name="destination_id" required>
        <option value="">-- Select Destination --</option>
        <?php while($row = $result->fetch_assoc()): ?>
            <option value="<?= $row['DestinationID'] ?>">
                <?= $row['Country'] . ' - ' . $row['City'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <!-- Duration & Base Price -->
    <div id="destination_info" style="margin-top:10px;">
        <p>Duration: <span id="duration">--</span> days</p>
        <p>Base Price: $<span id="baseprice">--</span></p>
    </div>

    <!-- Travel Date -->
    <label for="travel_date">Travel Date</label>
    <input type="date" name="date" required>

    <!-- Number of People -->
    <label for="people">Number of People</label>
    <input type="number" name="number_of_people" value="1" min="1" required>

    <!-- Customer ID (use session in real project) -->
    <input type="hidden" name="customer_id" value="1">

    <button type="submit">Next → Select Transport</button>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#destination').change(function() {
    var destination_id = $(this).val();
    if(destination_id){
        $.ajax({
            type: 'POST',
            url: 'get_destination_info.php',
            data: {destination_id: destination_id},
            dataType: 'json',
            success: function(data){
                $('#duration').text(data.Duration);
                $('#baseprice').text(data.BasePrice);
            },
            error: function(xhr, status, error){
                console.log('AJAX Error:', error);
            }
        });
    } else {
        $('#duration').text('--');
        $('#baseprice').text('--');
    }
});
</script>
