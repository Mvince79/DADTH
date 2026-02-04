<?php

namespace App\Interfaces;

interface CrudInterface
{

    /**
     * getAll - Lấy tất cả bản ghi của một resource
     * - Trả về mảng các bản ghi (array of assoc arrays)
     * - Model có thể hỗ trợ params (filter, limit, offset) trong implement cụ thể
     * @return array
     */
    public function getAll();

    /**
     * getOne - Lấy một bản ghi theo id
     * - $id: primary key của bảng (int)
     * - Trả về một array đại diện cho bản ghi hoặc null nếu không tồn tại
     * @param int $id
     * @return array|null
     */
    public function getOne(int $id);

    /**
     * create - Tạo mới bản ghi
     * - $data: assoc array các trường cần chèn
     * - Trả về id mới hoặc boolean success tuỳ implement
     * @param array $data
     * @return mixed
     */
    public function create(array $data);

    /**
     * update - Cập nhật bản ghi theo id
     * - $id: id bản ghi cần cập nhật
     * - $data: assoc array các trường cần thay đổi
     * - Trả về boolean success
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data);

    /**
     * delete - Xoá bản ghi theo id
     * - Nên trả về boolean để caller biết thành công hay không
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool;

}
