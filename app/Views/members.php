<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
    <h1>Members</h1>
    <a href="<?= base_url('members/add') ?>">Add New Member</a>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($members as $member): ?>
            <tr>
                <td><?= esc($member['name']) ?></td>
                <td><?= esc($member['email']) ?></td>
                <td><a href="<?= base_url('members/delete/'.$member['id']) ?>">Delete</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?= $this->endSection() ?>
