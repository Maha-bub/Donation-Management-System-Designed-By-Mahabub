<?php
/* ============================================================
   admin/campaigns.php — Full Campaign CRUD (with image upload)
   ============================================================ */
$page_title = 'Manage Campaigns';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_admin_login();

/* ── Upload helper ── */
function upload_campaign_image(array $file, ?string $old_image = null): ?string {
    if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) return null;

    $allowed = ['image/jpeg','image/jpg','image/png','image/webp','image/gif'];
    $mime    = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowed)) return 'ERR_TYPE';

    if ($file['size'] > 3 * 1024 * 1024) return 'ERR_SIZE'; // 3 MB max

    $ext    = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fname  = 'campaign_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
    $dir    = realpath(__DIR__ . '/../assets/images/campaigns');
    $dest   = $dir . DIRECTORY_SEPARATOR . $fname;

    if (!move_uploaded_file($file['tmp_name'], $dest)) return null;

    /* delete old image if exists */
    if ($old_image) {
        $old_path = $dir . DIRECTORY_SEPARATOR . basename($old_image);
        if (file_exists($old_path)) @unlink($old_path);
    }
    return 'assets/images/campaigns/' . $fname;
}

/* ─── HANDLE POST ACTIONS ─── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) { flash_set('error', 'Invalid security token. Please try again.'); header('Location: campaigns.php'); exit; }

    $action = $_POST['action'] ?? '';

    /* ── Toggle active/inactive ── */
    if ($action === 'toggle') {
        $id     = (int)$_POST['id'];
        $status = $_POST['current_status'] === 'active' ? 'inactive' : 'active';
        $pdo->prepare("UPDATE campaigns SET status=? WHERE id=?")->execute([$status, $id]);
        flash_set('success', "Campaign status updated to $status.");

    /* ── Delete ── */
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        /* delete image file too */
        $row = $pdo->prepare("SELECT image FROM campaigns WHERE id=?");
        $row->execute([$id]);
        $old = $row->fetchColumn();
        if ($old) {
            $p = realpath(__DIR__ . '/../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $old);
            if (file_exists($p)) @unlink($p);
        }
        $pdo->prepare("DELETE FROM campaigns WHERE id=?")->execute([$id]);
        flash_set('success', "Campaign deleted successfully.");

    /* ── Remove image only ── */
    } elseif ($action === 'remove_image') {
        $id  = (int)$_POST['id'];
        $row = $pdo->prepare("SELECT image FROM campaigns WHERE id=?");
        $row->execute([$id]);
        $old = $row->fetchColumn();
        if ($old) {
            $p = realpath(__DIR__ . '/../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $old);
            if (file_exists($p)) @unlink($p);
        }
        $pdo->prepare("UPDATE campaigns SET image=NULL WHERE id=?")->execute([$id]);
        flash_set('success', "Campaign image removed.");

    /* ── Add / Edit ── */
    } elseif (in_array($action, ['add','edit'])) {
        $id            = (int)($_POST['id'] ?? 0);
        $slug          = trim($_POST['slug']          ?? '');
        $title         = trim($_POST['title']         ?? '');
        $category      = trim($_POST['category']      ?? '');
        $icon          = trim($_POST['icon']          ?? 'fas fa-heart');
        $color         = trim($_POST['color']         ?? 'linear-gradient(135deg,#1a3a5c,#3b82c4)');
        $goal_amount   = floatval($_POST['goal_amount']   ?? 0);
        $raised_amount = floatval($_POST['raised_amount'] ?? 0);
        $pct_funded    = $goal_amount > 0 ? (int)round($raised_amount / $goal_amount * 100) : 0;
        $intro         = trim($_POST['intro']         ?? '');
        $status        = $_POST['status'] ?? 'active';
        $sort_order    = (int)($_POST['sort_order'] ?? 0);

        if (empty($slug) || empty($title) || empty($category)) {
            flash_set('error', 'Slug, Title and Category are required.');
            header('Location: campaigns.php' . ($id ? "?edit=$id" : '?add=1'));
            exit;
        }

        /* Handle image upload */
        $image_path = null;
        if (!empty($_FILES['image']['tmp_name'])) {
            /* get old image for replacement */
            $old_image = null;
            if ($action === 'edit' && $id) {
                $s = $pdo->prepare("SELECT image FROM campaigns WHERE id=?");
                $s->execute([$id]);
                $old_image = $s->fetchColumn() ?: null;
            }
            $result = upload_campaign_image($_FILES['image'], $old_image);
            if ($result === 'ERR_TYPE') { flash_set('error', 'Invalid file type. Allowed: JPG, PNG, WEBP, GIF.'); header('Location: campaigns.php' . ($id ? "?edit=$id" : '?add=1')); exit; }
            if ($result === 'ERR_SIZE') { flash_set('error', 'Image too large. Maximum size is 3 MB.'); header('Location: campaigns.php' . ($id ? "?edit=$id" : '?add=1')); exit; }
            $image_path = $result;
        }

        if ($action === 'add') {
            $pdo->prepare("INSERT INTO campaigns
                (slug,title,category,icon,color,goal_amount,raised_amount,pct_funded,intro,status,sort_order,image)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")
                ->execute([$slug,$title,$category,$icon,$color,$goal_amount,$raised_amount,$pct_funded,$intro,$status,$sort_order,$image_path]);
            flash_set('success', "Campaign \"$title\" added successfully.");
        } else {
            if ($image_path) {
                $pdo->prepare("UPDATE campaigns SET
                    slug=?,title=?,category=?,icon=?,color=?,goal_amount=?,raised_amount=?,pct_funded=?,intro=?,status=?,sort_order=?,image=?
                    WHERE id=?")
                    ->execute([$slug,$title,$category,$icon,$color,$goal_amount,$raised_amount,$pct_funded,$intro,$status,$sort_order,$image_path,$id]);
            } else {
                $pdo->prepare("UPDATE campaigns SET
                    slug=?,title=?,category=?,icon=?,color=?,goal_amount=?,raised_amount=?,pct_funded=?,intro=?,status=?,sort_order=?
                    WHERE id=?")
                    ->execute([$slug,$title,$category,$icon,$color,$goal_amount,$raised_amount,$pct_funded,$intro,$status,$sort_order,$id]);
            }
            flash_set('success', "Campaign \"$title\" updated successfully.");
        }
    }
    header('Location: campaigns.php');
    exit;
}

/* ── Ensure image column exists (auto-migration) ── */
try {
    $pdo->query("SELECT image FROM campaigns LIMIT 1");
} catch (PDOException $e) {
    $pdo->exec("ALTER TABLE campaigns ADD COLUMN image VARCHAR(255) DEFAULT NULL AFTER intro");
}

$campaigns = $pdo->query("SELECT * FROM campaigns ORDER BY sort_order ASC, id ASC")->fetchAll();
$edit_item = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM campaigns WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_item = $stmt->fetch();
}

include 'includes/admin-header.php';
?>

<div class="admin-page-header">
  <div>
    <h1><i class="fas fa-bullhorn"></i> Manage Campaigns</h1>
    <p>Add, edit, or toggle visibility of campaigns. <strong style="color:#1a7a4a;">Active campaigns appear on the homepage.</strong></p>
  </div>
  <button class="btn-add-campaign" onclick="toggleForm()">
    <i class="fas fa-plus"></i> Add Campaign
  </button>
</div>

<!-- ─── ADD / EDIT FORM ─── -->
<div class="campaign-form-wrap" id="campaignFormWrap" style="<?= ($edit_item || isset($_GET['add'])) ? '' : 'display:none;' ?>">
  <h3><?= $edit_item ? '✏️ Edit Campaign' : '➕ Add New Campaign' ?></h3>
  <form method="POST" action="campaigns.php" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <input type="hidden" name="action" value="<?= $edit_item ? 'edit' : 'add' ?>">
    <?php if ($edit_item): ?><input type="hidden" name="id" value="<?= $edit_item['id'] ?>"><?php endif; ?>

    <div class="cf-grid">
      <div class="cf-group">
        <label>Title <span class="req">*</span></label>
        <input type="text" name="title" id="titleInput" value="<?= htmlspecialchars($edit_item['title'] ?? '') ?>" placeholder="e.g. School Bags" required>
      </div>
      <div class="cf-group">
        <label>Slug <span class="req">*</span></label>
        <input type="text" name="slug" id="slugInput" value="<?= htmlspecialchars($edit_item['slug'] ?? '') ?>" placeholder="e.g. school-bags" required>
        <small>URL-friendly, lowercase, no spaces</small>
      </div>
      <div class="cf-group">
        <label>Category <span class="req">*</span></label>
        <input type="text" name="category" value="<?= htmlspecialchars($edit_item['category'] ?? '') ?>" placeholder="e.g. Education" required>
      </div>
      <div class="cf-group">
        <label>Font Awesome Icon</label>
        <input type="text" name="icon" value="<?= htmlspecialchars($edit_item['icon'] ?? 'fas fa-heart') ?>" placeholder="fas fa-heart">
        <small>Copy class from <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com</a></small>
      </div>
      <div class="cf-group cf-full">
        <label>Card Color (CSS gradient)</label>
        <input type="text" name="color" value="<?= htmlspecialchars($edit_item['color'] ?? 'linear-gradient(135deg,#1a3a5c,#3b82c4)') ?>" placeholder="linear-gradient(135deg,#1a3a5c,#3b82c4)">
        <small>Used as card background fallback when no image</small>
      </div>

      <!-- IMAGE UPLOAD -->
      <div class="cf-group cf-full">
        <label>Campaign Image</label>
        <div class="upload-area" id="uploadArea" onclick="document.getElementById('imageInput').click()">
          <?php if (!empty($edit_item['image'])): ?>
            <div class="upload-preview" id="uploadPreview">
              <img src="../<?= htmlspecialchars($edit_item['image']) ?>" alt="Current image" id="previewImg">
              <div class="upload-change-hint"><i class="fas fa-camera"></i> Click to change image</div>
            </div>
          <?php else: ?>
            <div class="upload-placeholder" id="uploadPlaceholder">
              <i class="fas fa-cloud-upload-alt"></i>
              <span>Click to upload image</span>
              <small>JPG, PNG, WEBP — max 3 MB</small>
            </div>
            <div class="upload-preview" id="uploadPreview" style="display:none;">
              <img src="" alt="Preview" id="previewImg">
              <div class="upload-change-hint"><i class="fas fa-camera"></i> Click to change</div>
            </div>
          <?php endif; ?>
        </div>
        <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/webp,image/gif" style="display:none;">
        <small style="margin-top:6px;display:block;">Replaces the card's color gradient when uploaded. Leave blank to keep existing.</small>

        <?php if (!empty($edit_item['image'])): ?>
        <div style="margin-top:8px;">
          <form method="POST" action="campaigns.php" style="display:inline;" onsubmit="return confirm('Remove this image?')">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="remove_image">
            <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
            <button type="submit" class="btn-remove-img"><i class="fas fa-trash"></i> Remove current image</button>
          </form>
        </div>
        <?php endif; ?>
      </div>

      <div class="cf-group">
        <label>Goal Amount (৳)</label>
        <input type="number" name="goal_amount" value="<?= htmlspecialchars((string)($edit_item['goal_amount'] ?? 100000)) ?>" min="1">
      </div>
      <div class="cf-group">
        <label>Raised Amount (৳)</label>
        <input type="number" name="raised_amount" value="<?= htmlspecialchars((string)($edit_item['raised_amount'] ?? 0)) ?>" min="0">
      </div>
      <div class="cf-group">
        <label>Sort Order</label>
        <input type="number" name="sort_order" value="<?= htmlspecialchars((string)($edit_item['sort_order'] ?? 0)) ?>" min="0">
        <small>Lower number = shown first</small>
      </div>
      <div class="cf-group">
        <label>Status</label>
        <select name="status">
          <option value="active"   <?= (($edit_item['status'] ?? 'active') === 'active')   ? 'selected' : '' ?>>🟢 Active (visible on website)</option>
          <option value="inactive" <?= (($edit_item['status'] ?? '')       === 'inactive') ? 'selected' : '' ?>>🔴 Inactive (hidden from website)</option>
        </select>
      </div>
      <div class="cf-group cf-full">
        <label>Short Description / Intro</label>
        <textarea name="intro" rows="3" placeholder="A brief description shown on the campaign card..."><?= htmlspecialchars($edit_item['intro'] ?? '') ?></textarea>
      </div>
    </div>

    <div class="cf-actions">
      <button type="submit" class="btn-save"><i class="fas fa-save"></i> <?= $edit_item ? 'Update Campaign' : 'Save Campaign' ?></button>
      <a href="campaigns.php" class="btn-cancel"><i class="fas fa-times"></i> Cancel</a>
    </div>
  </form>
</div>

<!-- ─── CAMPAIGNS TABLE ─── -->
<div class="campaigns-table-wrap">
  <table class="admin-table">
    <thead>
      <tr>
        <th>#</th>
        <th>Image</th>
        <th>Title</th>
        <th>Category</th>
        <th>Goal</th>
        <th>Raised</th>
        <th>Progress</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($campaigns)): ?>
        <tr><td colspan="9" style="text-align:center;padding:40px;color:#6b7280;">No campaigns yet. Click "Add Campaign" above.</td></tr>
      <?php endif; ?>
      <?php foreach ($campaigns as $c): ?>
      <tr class="<?= $c['status'] === 'inactive' ? 'row-inactive' : '' ?>">
        <td><?= $c['id'] ?></td>
        <td>
          <?php if (!empty($c['image'])): ?>
            <img src="../<?= htmlspecialchars($c['image']) ?>" alt="" class="table-thumb">
          <?php else: ?>
            <div class="table-thumb-placeholder" style="background:<?= htmlspecialchars($c['color']) ?>;"><i class="<?= htmlspecialchars($c['icon']) ?>"></i></div>
          <?php endif; ?>
        </td>
        <td>
          <div class="campaign-title-cell">
            <div>
              <div style="font-weight:600;"><?= htmlspecialchars($c['title']) ?></div>
              <div style="font-size:11px;color:#9ca3af;"><?= htmlspecialchars($c['slug']) ?></div>
            </div>
          </div>
        </td>
        <td><span class="cat-badge"><?= htmlspecialchars($c['category']) ?></span></td>
        <td>৳<?= number_format($c['goal_amount'], 0) ?></td>
        <td>৳<?= number_format($c['raised_amount'], 0) ?></td>
        <td>
          <div class="mini-progress">
            <div class="mini-bar" style="width:<?= min($c['pct_funded'],100) ?>%;"></div>
          </div>
          <span style="font-size:11px;color:#6b7280;"><?= $c['pct_funded'] ?>%</span>
        </td>
        <td>
          <form method="POST" style="display:inline;">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="toggle">
            <input type="hidden" name="id" value="<?= $c['id'] ?>">
            <input type="hidden" name="current_status" value="<?= $c['status'] ?>">
            <button type="submit" class="status-toggle <?= $c['status'] === 'active' ? 'st-active' : 'st-inactive' ?>">
              <?= $c['status'] === 'active' ? '🟢 Active' : '🔴 Inactive' ?>
            </button>
          </form>
        </td>
        <td>
          <div class="action-btns">
            <a href="campaigns.php?edit=<?= $c['id'] ?>" class="btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this campaign?')">
              <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= $c['id'] ?>">
              <button type="submit" class="btn-del" title="Delete"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<style>
.admin-page-header{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:24px;}
.admin-page-header h1{font-family:'Playfair Display',serif;font-size:22px;margin-bottom:4px;}
.admin-page-header p{font-size:13px;color:#6b7280;}
.btn-add-campaign{display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#0f5432,#1a7a4a);color:#fff;padding:10px 20px;border-radius:10px;border:none;font-size:14px;font-weight:600;cursor:pointer;transition:all .2s;font-family:inherit;}
.btn-add-campaign:hover{transform:translateY(-2px);box-shadow:0 4px 14px rgba(15,84,50,.3);}
.campaign-form-wrap{background:#fff;border:1px solid #d1e8d9;border-radius:16px;padding:28px;margin-bottom:28px;}
.campaign-form-wrap h3{font-family:'Playfair Display',serif;font-size:18px;margin-bottom:20px;}
.cf-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.cf-group{display:flex;flex-direction:column;gap:5px;}
.cf-full{grid-column:1/-1;}
.cf-group label{font-size:12.5px;font-weight:600;color:#374151;}
.cf-group small{font-size:11px;color:#9ca3af;}
.req{color:#e53e3e;}
.cf-group input,.cf-group select,.cf-group textarea{border:1.5px solid #d1e8d9;border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13.5px;outline:none;background:#fafdfb;color:#1a1a1a;transition:border-color .2s;}
.cf-group input:focus,.cf-group select:focus,.cf-group textarea:focus{border-color:#1a7a4a;box-shadow:0 0 0 3px rgba(26,122,74,.1);}
/* Upload area */
.upload-area{border:2px dashed #c4ddc8;border-radius:12px;padding:0;cursor:pointer;overflow:hidden;transition:border-color .2s;background:#fafdfb;min-height:140px;display:flex;align-items:center;justify-content:center;}
.upload-area:hover{border-color:#1a7a4a;background:#f0faf4;}
.upload-placeholder{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;padding:32px 20px;color:#6b7280;text-align:center;}
.upload-placeholder i{font-size:36px;color:#b8d8c0;}
.upload-placeholder span{font-size:14px;font-weight:600;color:#374151;}
.upload-placeholder small{font-size:11px;color:#9ca3af;}
.upload-preview{position:relative;width:100%;max-height:220px;overflow:hidden;display:flex;align-items:center;justify-content:center;background:#000;}
.upload-preview img{width:100%;max-height:220px;object-fit:cover;display:block;opacity:.85;transition:opacity .2s;}
.upload-area:hover .upload-preview img{opacity:.7;}
.upload-change-hint{position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,.55);color:#fff;text-align:center;padding:10px;font-size:13px;font-weight:600;}
.btn-remove-img{display:inline-flex;align-items:center;gap:6px;background:#fee2e2;color:#991b1b;border:none;border-radius:8px;padding:7px 14px;font-size:12.5px;font-weight:600;cursor:pointer;font-family:inherit;transition:all .2s;}
.btn-remove-img:hover{background:#991b1b;color:#fff;}
/* Table */
.cf-actions{display:flex;align-items:center;gap:12px;margin-top:20px;}
.btn-save{display:inline-flex;align-items:center;gap:7px;background:linear-gradient(135deg,#0f5432,#1a7a4a);color:#fff;padding:11px 24px;border-radius:10px;border:none;font-size:14px;font-weight:600;cursor:pointer;font-family:inherit;transition:all .2s;}
.btn-save:hover{transform:translateY(-1px);box-shadow:0 4px 14px rgba(15,84,50,.3);}
.btn-cancel{font-size:13.5px;color:#6b7280;text-decoration:none;padding:11px 18px;border-radius:10px;border:1px solid #e5e7eb;transition:all .2s;background:#fff;display:inline-flex;align-items:center;gap:6px;}
.btn-cancel:hover{background:#f3f4f6;}
.campaigns-table-wrap{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.06);border:1px solid #e8f5ec;}
.admin-table{width:100%;border-collapse:collapse;}
.admin-table thead tr{background:#f0faf4;}
.admin-table th{padding:12px 14px;font-size:12px;font-weight:700;color:#374151;text-align:left;letter-spacing:.5px;text-transform:uppercase;border-bottom:2px solid #d1e8d9;}
.admin-table td{padding:10px 14px;border-bottom:1px solid #f3f4f6;font-size:13.5px;vertical-align:middle;}
.admin-table tbody tr:hover{background:#f9fdfb;}
.row-inactive td{opacity:.55;}
.table-thumb{width:52px;height:40px;object-fit:cover;border-radius:6px;display:block;}
.table-thumb-placeholder{width:52px;height:40px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:14px;color:#fff;}
.campaign-title-cell{display:flex;align-items:center;gap:10px;}
.cat-badge{background:#e8f5ec;color:#1a7a4a;padding:3px 10px;border-radius:20px;font-size:11.5px;font-weight:600;}
.mini-progress{height:5px;background:#f3f4f6;border-radius:3px;width:80px;overflow:hidden;margin-bottom:3px;}
.mini-bar{height:100%;background:linear-gradient(90deg,#1a7a4a,#23a063);border-radius:3px;}
.status-toggle{border:none;border-radius:20px;padding:4px 12px;font-size:12px;font-weight:600;cursor:pointer;font-family:inherit;transition:all .2s;}
.st-active{background:#d1fae5;color:#065f46;}.st-active:hover{background:#fde8e8;color:#991b1b;}
.st-inactive{background:#fee2e2;color:#991b1b;}.st-inactive:hover{background:#d1fae5;color:#065f46;}
.action-btns{display:flex;gap:8px;align-items:center;}
.btn-edit{display:flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;background:#e8f5ec;color:#1a7a4a;text-decoration:none;transition:all .2s;}
.btn-edit:hover{background:#1a7a4a;color:#fff;}
.btn-del{display:flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:8px;background:#fee2e2;color:#991b1b;border:none;cursor:pointer;transition:all .2s;}
.btn-del:hover{background:#991b1b;color:#fff;}
@media(max-width:768px){.cf-grid{grid-template-columns:1fr;}.admin-table thead{display:none;}.admin-table tr{display:block;border:1px solid #e8f5ec;border-radius:10px;margin-bottom:10px;padding:10px;}.admin-table td{display:block;padding:5px 0;border:none;}}
</style>
<script>
function toggleForm(){
  var w=document.getElementById('campaignFormWrap');
  var hidden=w.style.display==='none'||w.style.display==='';
  w.style.display=hidden?'block':'none';
  if(hidden) w.scrollIntoView({behavior:'smooth',block:'start'});
}
/* Slug auto-generate */
var titleInput=document.getElementById('titleInput');
var slugInput=document.getElementById('slugInput');
if(titleInput&&slugInput){
  titleInput.addEventListener('input',function(){
    if(!slugInput.dataset.manual)
      slugInput.value=this.value.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');
  });
  slugInput.addEventListener('input',function(){ this.dataset.manual='1'; });
}
/* Image preview */
document.getElementById('imageInput').addEventListener('change',function(){
  var file=this.files[0];
  if(!file) return;
  var placeholder=document.getElementById('uploadPlaceholder');
  var preview=document.getElementById('uploadPreview');
  var img=document.getElementById('previewImg');
  var reader=new FileReader();
  reader.onload=function(e){
    img.src=e.target.result;
    if(placeholder) placeholder.style.display='none';
    preview.style.display='flex';
  };
  reader.readAsDataURL(file);
});
<?php if(isset($_GET['add'])): ?>
document.addEventListener('DOMContentLoaded',function(){
  var w=document.getElementById('campaignFormWrap');
  w.style.display='block';
  w.scrollIntoView({behavior:'smooth'});
});
<?php endif; ?>
</script>

<?php include 'includes/admin-footer.php'; ?>
