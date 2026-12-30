// The page only talks to OUR backend (api/...). The backend talks to the public API.
function showHolidays() {
  $('#result').text('Loading…');
  $.ajax({
    url: 'api/holidays.php',
    data: { country: $('#country').val(), year: $('#year').val() },
    dataType: 'json'
  })
    .done(render)
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger mb-0">').text(msg));
    });
}

function render(data) {
  const $result = $('#result').empty();
  $result.append($('<h2 class="h5">').text(data.country + ' ' + data.year + ' – ' + data.count + ' holidays'));

  if (data.next) {
    const when = data.next.daysLeft === 0 ? 'today'
      : data.next.daysLeft === 1 ? 'tomorrow'
      : 'in ' + data.next.daysLeft + ' days';
    $result.append($('<p class="alert alert-primary">').text('Next: ' + data.next.name + ', ' + when));
  } else {
    $result.append($('<p class="alert alert-secondary">').text('No holidays left in ' + data.year + '. Try the next year.'));
  }

  const $list = $('<ul class="list-group">');
  data.holidays.forEach(function (h) {
    const $names = $('<div>').append($('<div class="fw-semibold">').text(h.name));
    if (h.localName !== h.name) {
      $names.append($('<div class="text-muted small">').text(h.localName));
    }
    if (h.regional) { $names.append($('<span class="badge text-bg-info me-1">').text('regional')); }
    if (h.weekend) { $names.append($('<span class="badge text-bg-secondary">').text('weekend')); }

    const $date = $('<div class="text-end text-nowrap ms-3">')
      .append($('<div>').text(h.date), $('<div class="text-muted small">').text(h.weekday));
    $list.append($('<li class="list-group-item d-flex justify-content-between">').append($names, $date));
  });
  $result.append($list);
}

$(function () {
  $('#year').val(new Date().getFullYear());
  $('#form').on('submit', function (event) {
    event.preventDefault();
    showHolidays();
  });
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  showHolidays();
});
