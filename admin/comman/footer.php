

		<!--start overlay-->
		<div class="overlay toggle-icon"></div>
		<!--end overlay-->
		<!--Start Back To Top Button--> <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
		<!--End Back To Top Button-->
		<footer class="page-footer">
			<p class="mb-0">Copyright © 2025. All right reserved. <strong>Riditech solution</strong> </p>
		</footer>
	</div>
	<!--end wrapper-->

	<!-- Bootstrap JS -->
	<script src="assets/js/bootstrap.bundle.min.js"></script>
	<!--plugins-->
	<script src="assets/js/jquery.min.js"></script>
	<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
	<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
	<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
	<script src="assets/plugins/apexcharts-bundle/js/apexcharts.min.js"></script>
	<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
	<script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
 <!-- FullCalendar JS -->
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
	
	<script src="assets/js/index.js"></script>
	<!--app JS-->
	<script src="assets/js/app.js"></script>


  <!-- <script>
    document.addEventListener('DOMContentLoaded', function () {
      const calendarEl = document.getElementById('calendar');
      const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        dateClick: function (info) {
          alert('Clicked on: ' + info.dateStr);
        }
      });
      calendar.render();
    });
  </script> -->
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      selectable: true,
      dateClick: function (info) {
        // Set the clicked date in the hidden input
        document.getElementById('event-date').value = info.dateStr;

        // Show the Bootstrap modal
        const modal = new bootstrap.Modal(document.getElementById('scheduleModal'));
        modal.show();
      }
    });
    calendar.render();
  });

  // Optional: View all logic
  function viewAll(type) {
    alert('Redirect to full list of: ' + type);
  }

  function loadTodayLists() {
    fetch('fetch_todo.php')
        .then(res => res.text())
        .then(data => document.getElementById('todays-todo').innerHTML = data);

    fetch('fetch_meeting.php')
        .then(res => res.text())
        .then(data => document.getElementById('todays-meeting').innerHTML = data);
}

</script>



</body>
</html>