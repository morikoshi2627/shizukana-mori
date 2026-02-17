
<form method="POST" action="{{ route('board.store') }}" class="board-form">
  @csrf

  {{-- カテゴリー --}}
  <div class="form-group">
    <label for="category">カテゴリー</label>
    <select name="category" id="category" required>
      <option value="talk">つぶやき</option>
      <option value="worry">しんどい・相談</option>
      <option value="thanks">小さな報告</option>
    </select>
    <p class="form-note">※ 迷ったら「つぶやき」で大丈夫です</p>
  </div>

  {{-- 本文 --}}
  <div class="form-group">
    <label for="body">内容</label>
    <textarea
      name="body"
      id="body"
      rows="5"
      maxlength="1000"
      placeholder="ここに気持ちを書いてください。短くても大丈夫です。"
      required></textarea>
  </div>

  <button type="submit" class="submit-button">
    投稿する
  </button>
</form>