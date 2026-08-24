<!DOCTYPE html>
<html>
<head>
    <title>Create Ticket</title>
</head>
<body>

<h1>Create Ticket</h1>

<form method="post" action="/tickets/store">

    <p>
        <input
            type="text"
            name="title"
            placeholder="Ticket Title"
            required>
    </p>

    <p>
        <textarea
            name="description"
            placeholder="Describe the issue"
            required></textarea>
    </p>

    <p>
        <select name="priority">

            <option>Low</option>
            <option>Medium</option>
            <option>High</option>
            <option>Critical</option>

        </select>
    </p>

    <button type="submit">
        Create Ticket
    </button>

</form>

</body>
</html>