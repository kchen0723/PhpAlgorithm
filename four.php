<?php
    class TreeNode {
        public ?TreeNode $Left = null;
        public ?TreeNode $Right = null;
        public $NodeValue;

        public function __construct($nodeValue=null){
            $this->NodeValue = $nodeValue;
        }
    }

    class Tree {
        public ?TreeNode $Root;

        public function __construct($nodeValue=null){
           $this->Root = new TreeNode($nodeValue);
        }

        public function Min(){
            if($this->Root == null){
                return null;
            }
            return $this->MinHelp($this->Root);
        }
        private function MinHelp(TreeNode $node){
            $result = $node->NodeValue;
            if($node->Left != null){
                $leftMin = $this->MinHelp($node->Left);
                $result = min($result, $leftMin);
            }
            if($node->Right != null){
                $rightMin = $this->MinHelp($node->Right);
                $result = min($result, $rightMin);
            }
            return $result;
        }

        public function PreOrderIteration(){
            if($this->Root == null){
                return;
            }
            $stack = [];
            array_push($stack,$this->Root);
            while(count($stack) > 0){
                $current = array_pop($stack);
                print(" ");
                print($current->NodeValue);

                if($current->Right != null){
                    array_push($stack,$current->Right);
                }
                if($current ->Left != null){
                    array_push($stack,$current->Left);
                }
            }
        }

        public function LevelOrder(){
            if($this->Root == null){
                return;
            }
            $queue = [];
            array_unshift($queue, $this->Root);
            while(count($queue) > 0){
                $current = array_pop($stack);
                print("  ");
                print($current);

                if($current->Left != null){
                    array_unshift($queue, $current->Left);
                }
                if($current->Right != null){
                    array_unshift($queue, $current->Right);
                }
            }
        }

        public function IsSymmetric():bool{
            if($this->Root == null){
                return true;
            }
            return $this->IsSymmetricHelp($this->Root->Left, $this->Root->Right);
        }

        private function IsSymmetricHelp(?TreeNode $left, ?TreeNode $right):bool{
            if($left == null && $right == null){
                return true;
            }
            if($left == null || $right == null){
                return false;
            }
            if($left->NodeValue !== $right->NodeValue){
                return false;
            }
            $leftResult = $this->IsSymmetricHelp($left->Left, $right->Right);
            $rightResult = $this->IsSymmetricHelp($left->Right, $right->Left);
            return $leftResult && $rightResult;
        }
    }

    $t = new TreeNode();
    // var_dump($t);
    $t->NodeValue = 4;
    // var_dump($t);

    $t2 = new Tree(4);
    $t2->Root->Left = new TreeNode(6);
    // var_dump($t2);

    $min = $t2->Min();
    // var_dump($min);
    $t2->PreOrderIteration();
    $s = $t2->IsSymmetric();
    print("dump\n");
    print($s);
    print("dump\n");
    var_dump($s);
?>