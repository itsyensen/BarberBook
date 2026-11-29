      </main>
    </div>
  </div>

  <?php require __DIR__ . '/../landing/footer.php'; ?>

  <?php require __DIR__ . '/../flash.php'; ?>

  <script src="<?= url('scripts/main.js') ?>" defer></script>
  <script src="<?= url('scripts/admin.js') ?>" defer></script>
  <?php if ($adminPageScript !== ''): ?>
    <script src="<?= url('scripts/' . $adminPageScript) ?>" defer></script>
  <?php endif; ?>
</body>
</html>
