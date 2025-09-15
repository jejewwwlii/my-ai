    <!-- /#wrapper -->
    </div>
      <!-- PopUp Dialog -->
        <div class="loading">
            <div class="msg-box">
                <div class="d-flex align-items-center">
                    <strong>Loading...</strong>
                    <div class="spinner-border ml-auto text-warning" style="width: 1rem; height: 1rem;" role="status" aria-hidden="true"></div>
                </div>
            </div>
        </div>
    </body>
</html>

<script>
    $('#sub').on('click', function() {
        var $this = $(this);
        $this.button('loading');
        setTimeout(function() {
            $this.button('reset');
        }, 8000);
    });
</script>
