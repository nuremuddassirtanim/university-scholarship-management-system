<?php
// Colour of a status badge: green for good, red for rejected, blue for the rest.
function badgeClass($status)
{
    $green = ['Approved', 'Approve', 'Recommend', 'Active'];
    $red = ['Rejected', 'Reject', 'Dept Rejected', 'Not Recommend'];

    if (in_array($status, $green, true)) {
        return 'badge badge-green';
    }
    if (in_array($status, $red, true)) {
        return 'badge badge-red';
    }
    return 'badge';
}
