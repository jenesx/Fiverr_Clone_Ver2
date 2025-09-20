<?php  

class Proposal extends Database {

    public function createProposal($user_id, $subcategory_id, $description, $image, $min_price, $max_price) {
        $sql = "INSERT INTO proposals (user_id, subcategory_id, description, image, min_price, max_price) VALUES (?, ?, ?, ?, ?, ?)";
        return $this->executeNonQuery($sql, [$user_id, $subcategory_id, $description, $image, $min_price, $max_price]);
    }

    public function getProposals($id = null) {
        if ($id) {
            $sql = "SELECT proposals.*, fiverr_clone_users.*, subcategories.name AS subcategory_name, categories.name AS category_name 
                    FROM proposals 
                    JOIN fiverr_clone_users ON proposals.user_id = fiverr_clone_users.user_id 
                    JOIN subcategories ON proposals.subcategory_id = subcategories.subcategory_id 
                    JOIN categories ON subcategories.category_id = categories.category_id 
                    WHERE proposal_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT proposals.*, fiverr_clone_users.*, subcategories.name AS subcategory_name, categories.name AS category_name, 
                       proposals.date_added AS proposals_date_added
                FROM proposals 
                JOIN fiverr_clone_users ON proposals.user_id = fiverr_clone_users.user_id
                JOIN subcategories ON proposals.subcategory_id = subcategories.subcategory_id 
                JOIN categories ON subcategories.category_id = categories.category_id 
                ORDER BY proposals.date_added DESC";
        return $this->executeQuery($sql);
    }

    public function getProposalsByUserID($user_id) {
        $sql = "SELECT proposals.*, fiverr_clone_users.*, subcategories.name AS subcategory_name, categories.name AS category_name,
                       proposals.date_added AS proposals_date_added
                FROM proposals 
                JOIN fiverr_clone_users ON proposals.user_id = fiverr_clone_users.user_id
                JOIN subcategories ON proposals.subcategory_id = subcategories.subcategory_id 
                JOIN categories ON subcategories.category_id = categories.category_id 
                WHERE proposals.user_id = ?
                ORDER BY proposals.date_added DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    public function updateProposal($description, $min_price, $max_price, $proposal_id, $image = "") {
        if (!empty($image)) {
            $sql = "UPDATE proposals SET description = ?, image = ?, min_price = ?, max_price = ? WHERE proposal_id = ?";
            return $this->executeNonQuery($sql, [$description, $image, $min_price, $max_price, $proposal_id]);
        } else {
            $sql = "UPDATE proposals SET description = ?, min_price = ?, max_price = ? WHERE proposal_id = ?";
            return $this->executeNonQuery($sql, [$description, $min_price, $max_price, $proposal_id]);  
        }
    }

    public function addViewCount($proposal_id) {
        $sql = "UPDATE proposals SET view_count = view_count + 1 WHERE proposal_id = ?";
        return $this->executeNonQuery($sql, [$proposal_id]);
    }

    public function deleteProposal($id) {
        $sql = "DELETE FROM proposals WHERE proposal_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
}
?>
