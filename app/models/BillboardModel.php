<?php
/**
 * BillboardModel - Quản lý tương tác cơ sở dữ liệu ảnh slider billboard
 */
class BillboardModel extends Model
{
    protected string $table = 'billboards';

    /** Lấy toàn bộ danh sách ảnh billboard theo thứ tự cấu hình */
    public function getAllSorted(): array
    {
        $sql = "SELECT * FROM `{$this->table}` ORDER BY `sort_order` ASC, `id` DESC";
        return $this->db->query($sql);
    }
}