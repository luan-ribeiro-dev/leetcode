<?php
class ListNode {
    public ?int $val = 0;
    public ?ListNode $next = null;

    function __construct(?int $val = 0, ?ListNode $next = null) {
        $this->val = $val;
        $this->next = $next;
    }
}

class Solution {

    /**
     * @param ListNode $list1
     * @param ListNode $list2
     * @return ListNode
     */
    public function mergeTwoLists($list1, $list2) {
        $sorted_list = [];
        
        while ($list1 != null || $list2 != null) {
            if ($list1->val !== null) $sorted_list[] = $list1->val;
            if ($list2->val !== null) $sorted_list[] = $list2->val;

            $list1 = $list1->next != null ? $list1->next : null;
            $list2 = $list2->next != null ? $list2->next : null;
        }

        sort($sorted_list);

        if (!count($sorted_list)) return new ListNode(null, null);
        
        return $this->createSortedList($sorted_list, 0);
    }

    private function createSortedList(array $sorted_list, int $index) {
        if (!isset($sorted_list[$index])) return null;
        return new ListNode($sorted_list[$index], $this->createSortedList($sorted_list, $index + 1));
    }
}